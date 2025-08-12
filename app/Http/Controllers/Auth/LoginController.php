<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // ✅ tambahkan ini

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Ganti login field dari email ke kode_karyawan
     */
    public function username()
    {
        return 'IdKaryawan';
    }

    /**
     * Redirect berdasarkan role setelah login
     */
    protected function authenticated(Request $request, $user)
    {
        $user->update([
        'login_at' => Carbon::now()
    ]);

        if ($user->hasRole('AMT')) {
            return redirect()->route('slip.index');
        } elseif ($user->hasRole('Admin')) {
            return redirect()->route('payrolls.index');
        } elseif ($user->hasRole('demo')) {
            return redirect()->route('payrolls.index');
        } elseif ($user->hasRole('DEVELOPER')) {
            return redirect()->route('payrolls.index');
        }

        // Redirect default untuk role lain, misalnya admin
        return redirect()->intended($this->redirectPath());
    }
}
