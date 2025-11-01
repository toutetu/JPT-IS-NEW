@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h2 class="h4 mb-0"><i class="fas fa-users"></i> テストアカウント一覧</h2>
                </div>

                <div class="card-body">
                    <p class="lead mb-4">
                        ContactBook アプリケーションの動作確認用テストアカウント一覧です。<br>
                        全てのアカウントのパスワードは <strong class="text-danger">`Passw0rd!`</strong> で統一されています。
                    </p>

                    <!-- 管理者アカウント -->
                    <div class="mb-5">
                        <h3 class="h5 mb-3 border-bottom pb-2">
                            <span class="badge bg-danger me-2">管理者</span>
                            システム管理者アカウント
                        </h3>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>役割</th>
                                        <th>メールアドレス</th>
                                        <th>パスワード</th>
                                        <th>説明</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge bg-danger">システム管理者</span></td>
                                        <td><code>admin@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>システム全体の管理、ユーザー・クラス割当</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-light border">
                            <strong>管理者の主な機能：</strong>
                            <ul class="mb-0">
                                <li>ユーザー一覧表示・新規作成</li>
                                <li>生徒の在籍クラス変更</li>
                                <li>担任の担当クラス割当変更</li>
                                <li>ユーザー権限管理</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 担任アカウント -->
                    <div class="mb-5">
                        <h3 class="h5 mb-3 border-bottom pb-2">
                            <span class="badge bg-success me-2">担任</span>
                            担任アカウント（6名）
                        </h3>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>名前</th>
                                        <th>メールアドレス</th>
                                        <th>パスワード</th>
                                        <th>担当クラス</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>田中先生</td>
                                        <td><code>teacher1@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>1年A組</td>
                                    </tr>
                                    <tr>
                                        <td>佐藤先生</td>
                                        <td><code>teacher2@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>1年B組</td>
                                    </tr>
                                    <tr>
                                        <td>鈴木先生</td>
                                        <td><code>teacher3@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>2年A組</td>
                                    </tr>
                                    <tr>
                                        <td>高橋先生</td>
                                        <td><code>teacher4@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>2年B組</td>
                                    </tr>
                                    <tr>
                                        <td>山田先生</td>
                                        <td><code>teacher5@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>3年A組</td>
                                    </tr>
                                    <tr>
                                        <td>渡辺先生</td>
                                        <td><code>teacher6@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>3年B組</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="alert alert-light border">
                            <strong>担任の主な機能：</strong>
                            <ul class="mb-0">
                                <li>提出状況ダッシュボード（統計・フィルタ）</li>
                                <li>連絡帳の詳細確認・既読処理（👍 ✓ 既読マーク）</li>
                                <li>担当クラス生徒の過去記録確認</li>
                                <li>日付別提出一覧・未提出者確認</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 生徒アカウント -->
                    <div class="mb-4">
                        <h3 class="h5 mb-3 border-bottom pb-2">
                            <span class="badge bg-primary me-2">生徒</span>
                            生徒アカウント（24名）
                        </h3>
                        
                        <h4 class="h6 mb-2">1年A組</h4>
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>名前</th>
                                        <th>メールアドレス</th>
                                        <th>パスワード</th>
                                        <th>特徴</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>山田太郎</td>
                                        <td><code>student001@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>完璧な生徒（毎日提出）</td>
                                    </tr>
                                    <tr>
                                        <td>佐藤花子</td>
                                        <td><code>student002@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>普通の生徒（80%提出）</td>
                                    </tr>
                                    <tr>
                                        <td>田中一郎</td>
                                        <td><code>student003@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td>体調不良の生徒（60%提出）</td>
                                    </tr>
                                    <tr>
                                        <td>小林未提出</td>
                                        <td><code>student004@example.com</code></td>
                                        <td><code>Passw0rd!</code></td>
                                        <td><strong>未提出の生徒（0%提出）</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h4 class="h6 mb-2">その他のクラス（1年B組〜3年B組）</h4>
                        <div class="alert alert-light border">
                            <p class="mb-2"><strong>20名分のアカウント</strong></p>
                            <ul class="mb-0">
                                <li><strong>メールアドレス</strong>: <code>student005@example.com</code> 〜 <code>student024@example.com</code></li>
                                <li><strong>パスワード</strong>: 全て <code>Passw0rd!</code></li>
                                <li><strong>クラス構成</strong>: 各クラス4名（3名通常 + 1名未提出）</li>
                            </ul>
                        </div>

                        <div class="alert alert-light border mt-3">
                            <strong>生徒の主な機能：</strong>
                            <ul class="mb-0">
                                <li>マイ連絡帳一覧（過去の提出履歴）</li>
                                <li>提出カレンダー（提出状況の可視化）</li>
                                <li>新規連絡帳提出</li>
                                <li>提出内容の詳細表示・編集（未読時のみ）</li>
                                <li>体調・メンタルスコアの入力</li>
                            </ul>
                        </div>
                    </div>

                    <!-- 戻るボタン -->
                    <div class="mt-4">
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> ログイン画面に戻る
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

