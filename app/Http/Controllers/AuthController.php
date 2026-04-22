<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function showStudentLogin()
    {
        return view('auth.student-login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'contact_no' => 'required|string|max:20',
            'address' => 'required|string',
            'role' => 'required|in:admin,student',
        ];

        // Email is required for admin, optional for student
        if ($request->role === 'admin') {
            $rules['email'] = 'required|string|email|max:255|unique:users';
        } else {
            $rules['email'] = 'nullable|string|email|max:255|unique:users';
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'gender' => $validated['gender'],
            'dob' => $validated['dob'],
            'contact_no' => $validated['contact_no'],
            'address' => $validated['address'],
            'role' => $validated['role'],
            'student_id' => $validated['role'] === 'student' ? $this->generateStudentId() : null,
        ]);

        Auth::login($user);

        return $this->redirectBasedOnRole($user);
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])
                    ->where('role', 'admin')
                    ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->filled('remember'));
            $request->session()->regenerate();
            
            flash()
                ->option('timeout', 3000)
                ->success('Welcome back! BOSS');
                
            return redirect()->route('admin.dashboard');
        }

        flash()
        ->option('timeout', 3000)
        ->error('The provided credentials do not match our records or you are not an admin.');
        return back();
    }

    public function studentLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])
                    ->where('role', 'student')
                    ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user, $request->filled('remember'));
            $request->session()->regenerate();

            flash()
                ->option('timeout', 3000)
                ->success('Welcome to the Student Dashboard');

            return redirect()->route('student.dashboard');
        }

         flash()
        ->option('timeout', 2000)
        ->error('The provided credentials do not match our records or you are not an student.');
        return back();
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    private function redirectBasedOnRole($user)
    {
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('student.dashboard');
    }

    private function generateStudentId()
    {
        $year = date('Y');
        $lastStudent = User::where('role', 'student')
                          ->where('student_id', 'like', $year . '%')
                          ->orderBy('student_id', 'desc')
                          ->first();

        if ($lastStudent) {
            $lastNumber = intval(substr($lastStudent->student_id, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return $year . $newNumber;
    }
}
