<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
 
class CheckSubscriptionPlan
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only run for authenticated users
        if (!Auth::check()) {
            return $next($request);
        }
 
        $isActive = filter_var(env('PLAN_ACTIVE', true), FILTER_VALIDATE_BOOLEAN);
        if (!$isActive) {
            return $next($request);
        }
 
        $endDateStr = env('PLAN_END_DATE');
        if (!$endDateStr) {
            return $next($request);
        }
 
        try {
            $endDate = Carbon::parse($endDateStr)->endOfDay();
        } catch (\Exception $e) {
            return $next($request);
        }
 
        $now = Carbon::now();
        $warningDays = (int) env('PLAN_WARNING_DAYS', 30);
        $blockAfterExpiry = filter_var(env('PLAN_BLOCK_AFTER_EXPIRY', true), FILTER_VALIDATE_BOOLEAN);
 
        // Check if plan has expired
        if ($now->greaterThan($endDate)) {
            if ($blockAfterExpiry) {
                // If it's an AJAX or JSON request, return 403 JSON
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Your subscription plan has expired on ' . $endDate->format('d-m-Y') . '. Please renew your plan.'
                    ], 403);
                }
 
                // Logout user and redirect to login page with session error message
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
 
                $planName = env('PLAN_NAME', 'Starter');
                $formattedDate = $endDate->format('d-m-Y');
                $errorMsg = "Your \"{$planName}\" plan expired on {$formattedDate}. Access is restricted. Please contact us to renew:\nPhone: +91 9824734531\nEmail: info@fableadtechnolabs.com";
 
                return redirect()->route('auth.signin')->with('error', $errorMsg);
            }
        } else {
            // Plan is active, check remaining days
            $diffInDays = (int) floor($now->diffInDays($endDate, false));
 
            if ($diffInDays >= 0 && $diffInDays <= $warningDays) {
                // Show warning popup only on dashboard pages
                $routeName = $request->route() ? $request->route()->getName() : '';
                $isDashboardPage = $request->is('dashboard') ||
                                  $request->is('index') ||
                                  in_array($routeName, ['auth.dashboard', 'hr.dashboard'], true);
 
                if ($isDashboardPage) {
                    $todayDateStr = $now->format('Y-m-d');
                    $sessionKey = 'plan_warning_shown_' . $todayDateStr;
 
                    // Show alert once per day per session when visiting dashboard
                    if (!session()->has($sessionKey)) {
                        session()->put($sessionKey, true);
                        session()->flash('plan_warning_message', [
                            'plan_name' => env('PLAN_NAME', 'Starter'),
                            'end_date'  => $endDate->format('d F Y'),
                            'days_left' => $diffInDays,
                            'days_text' => $diffInDays === 0 ? 'Today' : $diffInDays . ' days'
                        ]);
                    }
                }
            }
        }
 
        return $next($request);
    }
}