<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManualController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        $role = $user->role;
        $view = match ($role) {
            'student' => 'manual.student',
            'teacher' => 'manual.teacher',
            'admin'   => 'manual.admin',
            default   => 'manual.common',
        };

        if (!view()->exists($view)) {
            $view = 'manual.common';
        }

        return view($view, [
            'user' => $user,
        ]);
    }

    public function testAccounts()
    {
        return view('test-accounts');
    }

    /**
     * ログインページからアクセス可能なロール別マニュアル（認証不要）
     */
    public function showPublic(string $role)
    {
        $view = match ($role) {
            'student' => 'manual.student',
            'teacher' => 'manual.teacher',
            'admin'   => 'manual.admin',
            default   => abort(404),
        };

        return view($view, ['user' => null]);
    }
}


