<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserPermission;
use App\Services\FaceRecognitionService;
use App\Services\StaffService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    
    public function getAllStaff(Request $request)
    {
        $user = Auth::guard('api')->user();
        $userBranchId = !empty($request->selectedSubAdminId)
            ? $request->selectedSubAdminId
            : ($user->id ?? null);

        // Pagination & search parameters
        $perPage = $request->input('per_page', 10);
        $page = $request->input('page', 1);
        $search = $request->input('search');

        $query = User::select(
            'id',
            'name',
            'email',
            'phone',
            'profile_image',
            'face_descriptor',
            'role',
            'gst_number',
            'pan_number'
        )
            ->where('role', 'staff')
            ->where('branch_id', $userBranchId)
            ->where('isDeleted', 0)
            ->with('details:user_id,country,city');

        // Apply search filter on name, email, phone
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('gst_number', 'LIKE', "%{$search}%")
                    ->orWhere('pan_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('details', function ($d) use ($search) {
                        $d->where('country', 'LIKE', "%{$search}%")
                            ->orWhere('city', 'LIKE', "%{$search}%");
                    });
            });
        }

        $staff = $query->orderByDesc('id')->paginate($perPage, ['*'], 'page', $page);

        // Map to include details (country, city)
        $data = $staff->map(function ($customer) {
            $details = $customer->details;
            return [
                'id'                => $customer->id,
                'name'              => $customer->name,
                'role'              => $customer->role,
                'email'             => $customer->email,
                'phone'             => $customer->phone,
                'gst_number'        => $customer->gst_number,
                'pan_number'        => $customer->pan_number,
                'profile_image'     => $customer->profile_image,
                'profile_image_url' => $customer->profile_image_url,
                'has_face_registered' => !empty($customer->face_descriptor),
                'country'           => $customer->details?->country ?? '',
                'city'              => $customer->details?->city ?? '',
            ];
        });

        return response()->json([
            'status' => true,
            'data'   => $data,
            'pagination' => [
                'current_page' => $staff->currentPage(),
                'last_page'    => $staff->lastPage(),
                'per_page'     => $staff->perPage(),
                'total'        => $staff->total(),
                'next_page_url' => $staff->nextPageUrl(),
                'prev_page_url' => $staff->previousPageUrl(),
            ]
        ], 200);
    }

    public function getCustomerById($id)
    {
        $customer = User::find($id);

        if (! $customer) {
            return response()->json([
                'status' => false,
                'error'  => 'Customer not found',
            ], 404);
        }

        return response()->json([
            'status'   => true,
            'customer' => $customer,
        ], 200);
    }

    public function createStaff(Request $request)
{
    $user    = Auth::guard('api')->user();
    $userBranchId = ! empty($request->sub_admin_id)
        ? $request->sub_admin_id
        : ($user->id ?? null);

    $rules =  [
        'customer_name' => 'required|string|max:80',
        'email'         => [
            'required',
            'email',
            Rule::unique('users', 'email')->where(function ($query) use ($userBranchId) {
                return $query->where('branch_id', $userBranchId)->where('isDeleted', 0);
            }),
        ],
        'phone'         => [
            'required',
            'numeric',
            'digits:10',
            Rule::unique('users')->where(function ($query) use ($userBranchId) {
                return $query->where('branch_id', $userBranchId)->where('isDeleted', 0);
            }),
        ],
        'gst_number'    => 'nullable|string|max:15',
        'pan_number'    => 'nullable|string|max:15',
        'country'       => 'nullable|string|max:100',
        'password' => [
            'required',
            'string',
            'max:255',
        ],
        'city'          => 'nullable|string|max:100',
        'address'       => 'nullable|string|max:500',
        'avatar'        => [
            'nullable',
            'image',
            'mimes:jpeg,png,jpg,webp,gif',
            'max:2048',
            function ($attribute, $value, $fail) {
                if ($value && !in_array($value->getClientOriginalExtension(), ['jpeg', 'png', 'jpg', 'webp', 'gif'])) {
                    $fail('The ' . $attribute . ' must be an image file (jpeg, png, jpg, webp, gif).');
                }
            },
        ],
        'attendance_address_id' => 'nullable|integer',
        'salary'                => 'nullable|numeric|min:0',
    ];

    $messages = [];

    $validator = Validator::make($request->all(), $rules, $messages);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 422);
    }

    $plainPassword = $request->password;
    $createdStaff = null;
    $faceDescriptor = $request->filled('face_descriptor')
        ? $this->faceRecognition()->normalizeDescriptor($request->input('face_descriptor'))
        : null;

    if ($request->filled('face_descriptor') && !$faceDescriptor) {
        return response()->json([
            'status' => false,
            'error' => 'Invalid face descriptor provided.',
        ], 422);
    }

    if ($faceDescriptor && ($duplicateFace = $this->findDuplicateRegisteredFace($faceDescriptor))) {
        return response()->json([
            'status' => false,
            'error' => 'This face is already registered to ' . $duplicateFace['user']->name . '. Please capture the correct staff face and try again.',
        ], 409);
    }

    DB::transaction(function () use ($request, $userBranchId, &$createdStaff, $faceDescriptor) {
        $customer = new User();
        $customer->name          = $request->customer_name;
        $customer->email         = $request->email;
        $customer->phone         = $request->phone;
        $customer->gst_number    = $request->gst_number;
        $customer->pan_number    = $request->pan_number;
        $customer->haspermission = $request->permission_type;
        $customer->password      = Hash::make($request->password);
        $customer->branch_id     = $userBranchId;
        $customer->attendance_address_id = $request->attendance_address_id;
        $customer->salary        = $request->input('salary', 0);
        $customer->role          = 'staff';
        $customer->status        = 1;

        if ($request->hasFile('avatar')) {
            $customer->profile_image = $request->file('avatar')
                ->store('staff', 'public');
        }

        if ($request->filled('captured_photo')) {
            $base64Image = $request->input('captured_photo');
            $imageName = 'face_' . time() . '_' . uniqid() . '.jpg';
            $imagePath = 'staff/faces/' . $imageName;
            
            // Remove the data:image/jpeg;base64, part
            $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
            \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, base64_decode($imageData));
            
            $customer->face_image = $imagePath;
        }

        if ($request->hasFile('face_photo')) {
            $customer->face_image = $request->file('face_photo')->store('staff/faces', 'public');
        }

        if ($faceDescriptor) {
            $customer->face_descriptor = $faceDescriptor;
        }

        $customer->save();
        $createdStaff = $customer;

        UserDetail::create([
            'user_id' => $customer->id,
            'country' => $request->country,
            'city'    => $request->city,
            'address' => $request->address,
        ]);

        if (is_array($request->modules)) {
            foreach ($request->modules as $moduleData) {
                UserPermission::create([
                    'user_id'   => $customer->id,
                    'module_id' => $moduleData['module_id'],
                    'view'      => isset($moduleData['view']) ? 1 : 0,
                    'add'       => isset($moduleData['add']) ? 1 : 0,
                    'edit'      => isset($moduleData['edit']) ? 1 : 0,
                    'delete'    => isset($moduleData['delete']) ? 1 : 0,
                ]);
            }
        }

        // 🔔 CREATE NOTIFICATION FOR STAFF CREATION
        Notification::create([
            'user_id'   => $customer->id, // admin/staff who created
            'type'      => 'staff',
            'title'     => 'New Staff Member Created',
            'message'   => $customer->name . ' has been added as staff successfully.',
            'link'      => '/staff-view/' . $customer->id,
            'is_read'   => 0,
            'is_sound'  => 0,
            'branch_id' => $userBranchId,
        ]);
    });

    $mailSent = false;
    if ($createdStaff) {
        $setting = Setting::where('branch_id', $createdStaff->branch_id)->first();
        $sendMailEnabled = is_null($setting?->send_mail) ? true : (bool) $setting->send_mail;

        if ($sendMailEnabled) {
            $mailSent = StaffService::sendStaffCreatedEmail($createdStaff, $plainPassword);
        } else {
            Log::info('Staff creation email skipped: send_mail is off for branch ' . $createdStaff->branch_id);
        }
    }

    return response()->json([
        'status'  => true,
        'message' => $mailSent
            ? 'Staff created successfully and email sent.'
            : 'Staff created successfully.',
        'mail_sent' => $mailSent,
    ], 201);
}

    public function deleteStaff(Request $request, $id)
    {
        $customer = User::find($id);

        if (! $customer) {
            return response()->json([
                'status' => false,
                'error'  => 'Staff not found',
            ], 404);
        }

        if (Order::where('user_id', $id)->exists()) {
            return response()->json([
                'status' => false,
                'error'  => 'This Staff cannot be deleted because they have placed orders.',
            ], 400);
        }

        DB::transaction(function () use ($id, $customer) {
            UserDetail::where('user_id', $id)->update(['isDeleted' => 1]);
            $customer->update(['isDeleted' => 1]);
        });

        return response()->json([
            'status'  => true,
            'message' => 'Staff deleted successfully!',
        ]);
    }

    public function getStaff($id)
    {
        $customer = User::with('details')->find($id);
        if (! $customer) {
            return response()->json(['status' => false, 'error' => 'Staff not found'], 404);
        }
        // dd($customer);

        // Get all modules
        $modules = Module::all();

        // Fetch permissions for this user
        $permissions = UserPermission::where('user_id', $id)->get();

        return response()->json([
            'status'      => true,
            'customer'    => $customer,
            'has_face_registered' => !empty($customer->face_descriptor),
            'modules'     => $modules,
            'permissions' => $permissions,
        ]);
    }

    public function updateStaff(Request $request, $id)
    {
        $userBranchId = User::where('id', $id)->value('branch_id');

        // Validate input data
        $validator = Validator::make($request->all(), [
            'staff_name' => 'required|string|max:80',
            'email'      => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($id)->where(function ($query) use ($userBranchId) {
                    return $query->where('branch_id', $userBranchId)->where('isDeleted', 0);
                }),
            ],
            'phone'      => [
                'required',
                'numeric',
                'digits:10',
                Rule::unique('users')->ignore($id)->where(function ($query) use ($userBranchId) {
                    return $query->where('branch_id', $userBranchId)->where('isDeleted', 0);
                }),
            ],
            'country'    => 'nullable|string|max:100',
            'city'       => 'nullable|string|max:100',
            'address'    => 'nullable|string|max:500',
            'password'   => 'nullable|string|max:255',
            'avatar'        => [
                'nullable',
                'image',      // Ensures it's an image
                'mimes:jpeg,png,jpg,webp,gif', // Only image formats
                'max:2048',   // Max 2MB
                function ($attribute, $value, $fail) {
                    // Additional check to ensure it's not a PDF or other document
                    if ($value && !in_array($value->getClientOriginalExtension(), ['jpeg', 'png', 'jpg', 'webp', 'gif'])) {
                        $fail('The ' . $attribute . ' must be an image file (jpeg, png, jpg, webp, gif).');
                    }
                },
            ],
            'attendance_address_id' => 'nullable|integer',
            'salary'                => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        // Find the user
        $customer = User::find($id);
        if (! $customer) {
            return response()->json([
                'status' => false,
                'error'  => 'Staff not found',
            ], 404);
        }

        $faceDescriptor = $request->filled('face_descriptor')
            ? $this->faceRecognition()->normalizeDescriptor($request->input('face_descriptor'))
            : null;

        if ($request->filled('face_descriptor') && !$faceDescriptor) {
            return response()->json([
                'status' => false,
                'error' => 'Invalid face descriptor provided.',
            ], 422);
        }

        if ($faceDescriptor && ($duplicateFace = $this->findDuplicateRegisteredFace($faceDescriptor, $customer->id))) {
            return response()->json([
                'status' => false,
                'error' => 'This face is already registered to ' . $duplicateFace['user']->name . '. Please capture the correct staff face and try again.',
            ], 409);
        }

        DB::transaction(function () use ($request, $customer, $id, $faceDescriptor) {
            // Update main user fields
            $customer->name          = $request->staff_name;
            $customer->email         = $request->email;
            $customer->phone         = $request->phone;
            $customer->gst_number    = $request->gst_number;
            $customer->pan_number    = $request->pan_number;
            $customer->haspermission = $request->permission_type;
            $customer->attendance_address_id = $request->attendance_address_id;
            $customer->salary        = $request->input('salary', $customer->salary ?? 0);
            $customer->role          = 'staff';

            if ($request->filled('password')) {
                $customer->password = Hash::make($request->password);
            }

            if ($request->hasFile('avatar')) {
                $path                    = $request->file('avatar')->store('staff', 'public');
                $customer->profile_image = $path;
            }

            if ($request->hasFile('face_photo')) {
                $path                    = $request->file('face_photo')->store('staff/faces', 'public');
                $customer->face_image    = $path;
            }

            if ($request->filled('captured_photo')) {
                $base64Image = $request->input('captured_photo');
                $imageName = 'face_' . time() . '_' . uniqid() . '.jpg';
                $imagePath = 'staff/faces/' . $imageName;
                $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
                \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, base64_decode($imageData));
                $customer->face_image = $imagePath;
            }

            if ($faceDescriptor) {
                $customer->face_descriptor = $faceDescriptor;
            }

            $customer->save();

            // Update or create user details
            $customerDetail          = UserDetail::firstOrNew(['user_id' => $id]);
            $customerDetail->country = $request->country;
            $customerDetail->city    = $request->city;
            $customerDetail->address = $request->address;
            $customerDetail->save();

            // Update permissions according to selected permission type
            if ((int) $request->input('permission_type', 0) === 0) {
                // Without permission: remove all permissions
                UserPermission::where('user_id', $customer->id)->delete();
            } else {
                $moduleInputs = $request->input('modules', []);

                // Upsert submitted permissions (keep module even if all 0)
                foreach ($moduleInputs as $moduleData) {

                    UserPermission::updateOrCreate(
                        [
                            'user_id'   => $customer->id,
                            'module_id' => (int) $moduleData['module_id'],
                        ],
                        [
                            'view'   => ! empty($moduleData['view']) ? (int) $moduleData['view'] : 0,
                            'add'    => ! empty($moduleData['add']) ? (int) $moduleData['add'] : 0,
                            'edit'   => ! empty($moduleData['edit']) ? (int) $moduleData['edit'] : 0,
                            'delete' => ! empty($moduleData['delete']) ? (int) $moduleData['delete'] : 0,
                        ]
                    );
                }
            }
            // dd($moduleData);
        });
        return response()->json([
            'status'        => true,
            'message'       => 'Staff updated successfully!',
            'data'          => [
                'user_id' => $customer->id,
            ],
            'staff'         => $customer,
            'staff_details' => $customer->details ?? null,
        ]);
    }
    public function getStaffProfile($id)
    {
        $user = User::with('userDetail')->find($id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $permissions = UserPermission::with('module')
            ->where('user_id', $id)
            ->get()
            ->map(function ($perm) {
                return [
                    'module' => $perm->module->module ?? 'Unknown',
                    'view'   => (bool) $perm->view,
                    'add'    => (bool) $perm->add,
                    'edit'   => (bool) $perm->edit,
                    'delete' => (bool) $perm->delete,
                ];
            });

        return response()->json([
            'name'          => $user->name,
            'email'         => $user->email,
            'phone'         => $user->phone,
            'gst_number'    => $user->gst_number,
            'role'          => $user->role,
            'attendance_address_id' => $user->attendance_address_id,
            'profile_image' => $user->profile_image,
            'address'       => $user->userDetail->address ?? 'N/A',
            'city'          => $user->userDetail->city ?? 'N/A',
            'country'       => $user->userDetail->country ?? 'N/A',
            'permissions'   => $permissions,
        ]);
    }

    public function index()
    {
        $modules = Module::select('id', 'module as module_name', 'created_at')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Modules fetched successfully',
            'data'    => $modules,
        ], 200);
    }

    public function registerFace(Request $request)
    {
        $operator = $this->authenticatedOperator();
        if (!$operator) {
            return response()->json([
                'status' => false,
                'error' => 'Unauthorized',
            ], 401);
        }

        if (in_array($operator->role, ['staff', 'customer', 'vendor'], true)) {
            return response()->json([
                'status' => false,
                'error' => 'Only admin users can register staff faces.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'staff_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'staff')->where('isDeleted', 0);
                }),
            ],
            'face_descriptor' => 'required|array|size:128',
            'face_descriptor.*' => 'numeric',
            'selectedSubAdminId' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $staff = User::where('role', 'staff')
            ->where('isDeleted', 0)
            ->find($request->staff_id);

        if (!$staff) {
            return response()->json([
                'status' => false,
                'error' => 'Staff not found.',
            ], 404);
        }

        if (!$this->canRegisterFaceForStaff($operator, $staff, $request->input('selectedSubAdminId'))) {
            return response()->json([
                'status' => false,
                'error' => 'You are not allowed to register face data for this staff member.',
            ], 403);
        }

        $descriptor = $this->faceRecognition()->normalizeDescriptor($request->input('face_descriptor'));
        if (!$descriptor) {
            return response()->json([
                'status' => false,
                'error' => 'Invalid face descriptor provided.',
            ], 422);
        }

        if ($duplicateFace = $this->findDuplicateRegisteredFace($descriptor, $staff->id)) {
            return response()->json([
                'status' => false,
                'error' => 'This face is already registered to ' . $duplicateFace['user']->name . '. Please capture the correct staff face and try again.',
            ], 409);
        }

        $staff->face_descriptor = $descriptor;

        if ($request->filled('captured_photo')) {
            $base64Image = $request->input('captured_photo');
            $imageName = 'face_' . time() . '_' . uniqid() . '.jpg';
            $imagePath = 'staff/faces/' . $imageName;
            
            // Remove the data:image/jpeg;base64, part
            $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
            \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, base64_decode($imageData));
            
            $staff->face_image = $imagePath;
        }

        $staff->save();

        return response()->json([
            'status' => true,
            'message' => 'Face registered successfully for ' . $staff->name . '.',
        ]);
    }

    protected function authenticatedOperator(): ?User
    {
        return Auth::guard('api')->user() ?? Auth::guard('web')->user();
    }

    protected function canRegisterFaceForStaff(User $operator, User $staff, mixed $selectedSubAdminId): bool
    {
        if ($operator->role === 'admin') {
            if (filled($selectedSubAdminId) && !in_array($selectedSubAdminId, ['null', 'undefined'], true)) {
                return (int) $staff->branch_id === (int) $selectedSubAdminId;
            }

            return true;
        }

        if ($operator->role === 'sub-admin') {
            return (int) $staff->branch_id === (int) $operator->id;
        }

        return false;
    }

    protected function faceRecognition(): FaceRecognitionService
    {
        return app(FaceRecognitionService::class);
    }

    protected function findDuplicateRegisteredFace(array $descriptor, ?int $excludeUserId = null): ?array
    {
        $staffMembers = User::query()
            ->where('role', 'staff')
            ->where('isDeleted', 0)
            ->whereNotNull('face_descriptor')
            ->get(['id', 'name', 'face_descriptor']);

        return $this->faceRecognition()->findDuplicateFace($descriptor, $staffMembers, $excludeUserId);
    }
}
