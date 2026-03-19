<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * ロール選択ページを表示
     */
    public function showLoginForm()
    {
        return view('auth.select_role');
    }

    /**
     * ロール別ログインフォームを表示
     */
    public function showRoleLoginForm(string $role)
    {
        if (!in_array($role, ['student', 'teacher', 'admin'])) {
            return redirect()->route('login');
        }

        return view('auth.login_role', compact('role'));
    }

    /**
     * ロール別ログイン処理
     */
    public function roleLogin(Request $request, string $role)
    {
        if (!in_array($role, ['student', 'teacher', 'admin'])) {
            return redirect()->route('login');
        }

        $this->validateLogin($request);

        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $credentials = $this->credentials($request);
        $credentials['role'] = $role;

        if ($this->guard()->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $this->clearLoginAttempts($request);
            return $this->authenticated($request, $this->guard()->user())
                ?: redirect()->intended($this->redirectPath());
        }

        $this->incrementLoginAttempts($request);

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'メールアドレスまたはパスワードが正しくないか、選択したロールと一致しません。']);
    }

    /**
     * ログイン成功後のリダイレクト先
     */
    protected function authenticated(Request $request, $user)
    {
        switch ($user->role) {
            case 'teacher':
                return redirect()->route('teacher.daily_logs.index');
            case 'student':
                return redirect()->route('student.daily_logs.index');
            case 'admin':
                return redirect()->route('admin.users.index');
            default:
                return redirect()->intended($this->redirectPath());
        }
    }
}
