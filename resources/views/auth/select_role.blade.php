@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-4">
                <h2>連絡帳システム</h2>
                <p class="text-muted">ログインするアカウントの種類を選択してください</p>
            </div>

            <div class="row g-4">
                {{-- 生徒 --}}
                <div class="col-md-4">
                    <a href="{{ route('login.role', 'student') }}" class="text-decoration-none">
                        <div class="card h-100 border-primary shadow-sm text-center role-card">
                            <div class="card-body py-5">
                                <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                                <h4 class="card-title text-dark">生徒</h4>
                                <p class="card-text text-muted small">連絡帳の記入・提出</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- 教師 --}}
                <div class="col-md-4">
                    <a href="{{ route('login.role', 'teacher') }}" class="text-decoration-none">
                        <div class="card h-100 border-success shadow-sm text-center role-card">
                            <div class="card-body py-5">
                                <i class="fas fa-chalkboard-teacher fa-3x text-success mb-3"></i>
                                <h4 class="card-title text-dark">教師</h4>
                                <p class="card-text text-muted small">提出状況の確認・既読処理</p>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- 管理者 --}}
                <div class="col-md-4">
                    <a href="{{ route('login.role', 'admin') }}" class="text-decoration-none">
                        <div class="card h-100 border-danger shadow-sm text-center role-card">
                            <div class="card-body py-5">
                                <i class="fas fa-user-shield fa-3x text-danger mb-3"></i>
                                <h4 class="card-title text-dark">管理者</h4>
                                <p class="card-text text-muted small">ユーザー・クラス管理</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .role-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        cursor: pointer;
    }
    .role-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection
