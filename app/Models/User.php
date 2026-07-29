<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
// use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'branch_id',
        'name',
        'username',
        'company_name',
        'email',
        'phone',
        'role',
        'state_code',
        'gst_number',
        'pan_number',
        'password',
        'isDeleted',
        'profile_image',
        'face_image',
        'face_descriptor',
        'haspermission',
        'created_by',
        'attendance_address_id',
        'salary',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'face_descriptor',
    ];

    protected $appends = ['profile_image_url', 'face_image_url'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'face_descriptor'   => 'array',
        'salary'            => 'decimal:2',
    ];

    public function details()
    {
        return $this->hasOne(UserDetail::class, 'user_id', 'id');
    }
    public function userDetail()
    {
        return $this->hasOne(UserDetail::class, 'user_id');
    }
    public function getProfileImageUrlAttribute()
    {
        $basePath = env('ImagePath', '/'); // default "/" if not set

        if ($this->profile_image) {
            return url($basePath . 'storage/' . $this->profile_image);
        }

        // fallback image
        return url($basePath . 'admin/assets/img/customer/customer5.jpg');
    }

    public function getFaceImageUrlAttribute()
    {
        $basePath = env('ImagePath', '/');

        if ($this->face_image) {
            return url($basePath . 'storage/' . $this->face_image);
        }

        return null;
    }
    // User.php
    public function permissions()
    {
        return $this->hasMany(UserPermission::class, 'user_id');
    }

    public function plan()
    {
        return $this->belongsTo(\App\Models\Plan::class, 'plan_id');
    }

    /**
     * Get the active plan for the user/admin.
     */
    public function getActivePlan()
    {
        if ($this->plan_id && $this->plan) {
            return $this->plan;
        }

        if (! empty($this->branch_id)) {
            $plan = \App\Models\Plan::where('sub_branch_id', $this->branch_id)->where('is_active', 1)->latest('id')->first();
            if ($plan) {
                return $plan;
            }
        }

        return \App\Models\Plan::where('is_active', 1)->latest('id')->first();
    }

    /**
     * Check plan expiry status using Carbon date comparison.
     */
    public function checkPlanExpiryStatus(): array
    {
        $plan = $this->getActivePlan();

        if (! $plan || empty($plan->end_date)) {
            return [
                'status' => 'active',
                'message' => null,
                'plan_name' => $plan?->name ?? null,
                'end_date' => null,
                'days_remaining' => null,
                'days_text' => null,
            ];
        }

        $today = Carbon::today('Asia/Kolkata');
        $endDate = Carbon::parse($plan->end_date, 'Asia/Kolkata')->startOfDay();
        $warningStartDate = $endDate->copy()->subDays(30);
        $daysRemaining = $today->lte($endDate) ? $today->diffInDays($endDate) : 0;
        $daysText = $daysRemaining === 1 ? '1 day' : $daysRemaining . ' days';

        if ($today->gt($endDate)) {
            return [
                'status' => 'expired',
                'message' => 'Your subscription plan has expired. Please renew your plan to continue using the system.',
                'plan_name' => $plan->name,
                'end_date' => $endDate->format('d-m-Y'),
                'days_remaining' => 0,
                'days_text' => 'Expired',
            ];
        }

        if ($today->gte($warningStartDate)) {
            $formattedDate = $endDate->format('d-m-Y');
            return [
                'status' => 'warning',
                'message' => "Your subscription plan will expire on {$formattedDate}. Please renew your plan to avoid interruption of service.",
                'plan_name' => $plan->name,
                'end_date' => $formattedDate,
                'days_remaining' => $daysRemaining,
                'days_text' => $daysText,
            ];
        }

        return [
            'status' => 'active',
            'message' => null,
            'plan_name' => $plan->name,
            'end_date' => $endDate->format('d-m-Y'),
            'days_remaining' => $daysRemaining,
            'days_text' => $daysText,
        ];
    }
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = Carbon::now('Asia/Kolkata');
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });

        static::updating(function ($model) {
            $model->updated_at = Carbon::now('Asia/Kolkata');
        });
    }

    public function attendanceLocation()
    {
        return $this->belongsTo(AttendanceLocation::class, 'attendance_address_id');
    }
}
