<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('Admin.login', [
            'canRegister' => User::count() === 0,
        ]);
    }

    public function showRegister()
    {
        if (User::count() > 0 && !Auth::check()) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Admin registration is restricted. Please login as an existing admin.');
        }

        return view('Admin.register', [
            'roles' => User::ROLES,
            'isFirstSetup' => User::count() === 0,
        ]);
    }

    public function Register(Request $request)
    {
        if (User::count() > 0 && !Auth::check()) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Admin registration is restricted. Please login as an existing admin.');
        }

        $isFirstSetup = User::count() === 0;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => ['required', 'digits:10', 'unique:users,phone'],
            'role' => ['required', Rule::in(User::ROLES)],
            'is_active' => 'nullable|boolean',
            'password' => [
                'required',
                'string',
                'min:8',          // Minimum 8 characters
                'regex:/[A-Z]/',  // At least 1 uppercase letter
                'regex:/[a-z]/',  // At least 1 lowercase letter
                'regex:/[0-9]/',  // At least 1 number
                'regex:/[@$!%*#?&]/', // At least 1 special character
                'confirmed'       // password_confirmation se match karega
            ],
        ], [
            'phone.digits' => 'Mobile number must be exactly 10 digits.',
            'password.confirmed' => 'Password and Confirm Password must match.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.regex' => 'Password must contain uppercase, lowercase, number and special character.'
        ]);

        $alreadyLoggedIn = Auth::check();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => trim($request->phone),
            'role' => $isFirstSetup ? 'Owner' : $request->role,
            'is_active' => $isFirstSetup ? true : $request->boolean('is_active', true),
            'email_verified_at' => now(),
            'password' => bcrypt($request->password),
            'remember_token' => Str::random(10),
        ]);
        if ($user) {
            if ($alreadyLoggedIn) {
                return redirect()->route('admin.dashboard')->with('success', "Team account for {$user->name} ({$user->role}) created successfully.");
            }

            return redirect()->route('admin.login')->with('success', 'Registration successful. Please login.');
        } else {
            return back()->with('error', 'Registration failed. Please try again.');
        }
    }


    public function login(Request $request)
    {
        if (!$request->filled('login') && $request->filled('email')) {
            $request->merge(['login' => $request->input('email')]);
        }

        $request->validate([
            'login' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'login.required' => 'Please enter your Email or Phone Number.',
        ]);

        $identifier = trim((string) $request->input('login'));
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $isTenDigitPhone = preg_match('/^[0-9]{10}$/', $identifier) === 1;

        if (!$isEmail && !$isTenDigitPhone) {
            return back()
                ->withInput($request->only('login', 'email', 'remember'))
                ->withErrors([
                    'login' => 'Please enter a valid Email address or 10-digit Mobile Number.',
                ]);
        }

        $throttleKey = Str::lower($identifier) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('login', 'email', 'remember'))
                ->with('error', "Too many login attempts. Please try again in {$seconds} seconds.");
        }

        $field = $isEmail ? 'email' : 'phone';
        $user = User::where($field, $identifier)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if (!$user->is_active) {
                return back()
                    ->withInput($request->only('login', 'email', 'remember'))
                    ->with('error', 'Your account is currently Inactive. Please contact the Studio Owner.');
            }

            RateLimiter::clear($throttleKey);
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            session(['admin_last_activity' => now()->timestamp]);

            return redirect()->route('admin.dashboard')
                ->with('success', "Welcome back, {$user->name} ({$user->role})!");
        }

        RateLimiter::hit($throttleKey, 60);

        return back()
            ->withInput($request->only('login', 'email', 'remember'))
            ->with('error', 'Invalid Email/Phone or Password');
    }


    public function dashboard()
    {
        $activeBookings = Booking::where('status', '!=', Booking::STATUS_CANCELLED)->get();

        $bookingStats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'upcoming' => Booking::where('status', Booking::STATUS_CONFIRMED)
                ->whereDate('event_date', '>=', now()->toDateString())
                ->count(),
            'online' => Booking::where('booking_source', Booking::SOURCE_ONLINE)->count(),
            'offline' => Booking::where('booking_source', Booking::SOURCE_OFFLINE)->count(),
        ];

        $paymentStats = [
            'total_value' => (int) $activeBookings->sum('total_amount'),
            'total_advance' => (int) $activeBookings->sum('advance_amount'),
            'upi_advance' => (int) $activeBookings->where('payment_mode', Booking::PAYMENT_UPI)->sum('advance_amount'),
            'cash_advance' => (int) $activeBookings->where('payment_mode', Booking::PAYMENT_CASH)->sum('advance_amount'),
            'pending_due' => (int) $activeBookings->sum(function ($booking) {
                return $booking->balance_amount ?? 0;
            }),
        ];

        $upcomingSevenDays = Booking::where('status', Booking::STATUS_CONFIRMED)
            ->whereBetween('event_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->orderBy('event_date', 'asc')
            ->get();

        $recentBookings = Booking::orderBy('created_at', 'desc')->limit(6)->get();
        $teamMembers = User::orderBy('id', 'asc')->get();

        return view('Admin.dashboard', compact('bookingStats', 'paymentStats', 'upcomingSevenDays', 'recentBookings', 'teamMembers'));
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own currently logged-in account.');
        }

        $user->update([
            'is_active' => !$user->is_active,
        ]);

        $state = $user->is_active ? 'Active' : 'Inactive';

        return back()->with('success', "{$user->name} ({$user->role}) is now {$state}.");
    }

    public function keepAlive()
    {
        return response()->json([
            'ok' => true,
            'timestamp' => now()->timestamp,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->input('reason') === 'timeout') {
            return redirect()->route('admin.login')
                ->with('error', 'Session expired due to inactivity. Please login again.');
        }

        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
