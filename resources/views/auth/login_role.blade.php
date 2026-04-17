@extends('layouts.app')

@php
    $roleConfig = [
        'student' => [
            'label' => '生徒',
            'icon' => 'fas fa-user-graduate',
            'color' => 'primary',
            'accounts' => [
                ['email' => 'student001@example.com', 'password' => 'Passw0rd!', 'name' => '生徒001'],
                ['email' => 'student002@example.com', 'password' => 'Passw0rd!', 'name' => '生徒002'],
                ['email' => 'student003@example.com', 'password' => 'Passw0rd!', 'name' => '生徒003'],
            ],
        ],
        'teacher' => [
            'label' => '教師',
            'icon' => 'fas fa-chalkboard-teacher',
            'color' => 'success',
            'accounts' => [
                ['email' => 'teacher1@example.com', 'password' => 'Passw0rd!', 'name' => '担任1'],
                ['email' => 'teacher2@example.com', 'password' => 'Passw0rd!', 'name' => '担任2'],
                ['email' => 'teacher3@example.com', 'password' => 'Passw0rd!', 'name' => '担任3'],
            ],
        ],
        'admin' => [
            'label' => 'システム管理者',
            'icon' => 'fas fa-user-shield',
            'color' => 'danger',
            'accounts' => [
                ['email' => 'admin@example.com', 'password' => 'Passw0rd!', 'name' => '管理者'],
            ],
        ],
    ];

    $config = $roleConfig[$role] ?? $roleConfig['student'];
@endphp

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="mb-3">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <i class="fas fa-arrow-left"></i> ロール選択に戻る
                </a>
            </div>

            <div class="card">
                <div class="card-header bg-{{ $config['color'] }} text-white">
                    <i class="{{ $config['icon'] }}"></i> {{ $config['label'] }}ログイン
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login.role.post', $role) }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">メールアドレス</label>
                            <div class="col-md-6">
                                <input id="email" type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}"
                                       required autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">パスワード</label>
                            <div class="col-md-6">
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        ログイン状態を保持する
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-{{ $config['color'] }}">
                                    <i class="{{ $config['icon'] }}"></i> ログイン
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- マニュアルリンク --}}
            <div class="text-center mt-4">
                <a href="{{ route('manual.public', $role) }}" target="_blank" class="btn btn-outline-{{ $config['color'] }} manual-btn">
                    <i class="fas fa-book me-2"></i>{{ $config['label'] }}向け操作マニュアルを見る
                </a>
            </div>

            {{-- テスト用アカウント情報 --}}
            <div class="card mt-4 border-info">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-info-circle"></i> テスト用アカウント（{{ $config['label'] }}）
                </div>
                <div class="card-body">
                    <p class="mb-3 text-muted small">
                        以下のテストアカウントでログインできます。パスワードは全て共通です。
                    </p>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>アカウント</th>
                                    <th>メールアドレス</th>
                                    <th>パスワード</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($config['accounts'] as $account)
                                    <tr>
                                        <td>{{ $account['name'] }}</td>
                                        <td><code>{{ $account['email'] }}</code></td>
                                        <td><code>{{ $account['password'] }}</code></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <p class="mb-0 small text-muted">
                            <i class="fas fa-book"></i>
                            全てのテストアカウントは
                            <a href="{{ route('test.accounts') }}" target="_blank" class="text-decoration-none">
                                テストアカウント一覧ページ
                            </a>
                            をご確認ください。
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .manual-btn {
        display: inline-block;
        padding: 12px 28px;
        font-size: 1rem;
        font-weight: 600;
        border-width: 2px;
        border-radius: 8px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }
    .manual-btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }
    .manual-btn:active {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
