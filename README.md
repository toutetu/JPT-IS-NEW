# ContactBook

JPT Web課題1の実装リポジトリです。  
学校向け連絡帳システムを Laravel で構築しています。

---

## 📚 ドキュメント

このプロジェクトの詳細なドキュメントは **`doc/`** ディレクトリに格納されています。

### 🎯 利用マニュアル・運用情報

**場所**: [`doc/アプリケーションのマニュアル/`](./doc/アプリケーションのマニュアル/)

- [**アプリケーションの利用マニュアル**](./doc/アプリケーションのマニュアル/アプリケーションの利用マニュアル.md)  
  各ロール（生徒・先生・管理者）向けのマニュアル（オンライン版・PDF版）

- [**テストアカウント一覧**](./doc/テストアカウント一覧.md)  
  ログインに使用するテストアカウント情報

- [**デプロイ先＆デプロイ手順**](./doc/デプロイ先＆デプロイ手順.md)  
  Laravel Cloudへのデプロイ方法と設定

- [**ER図**](./doc/er_diagram.md)  
  データベース設計図

- [**CSV取込サンプル**](./doc/CSV取込サンプル/)  
  ユーザー一括登録・クラス割り当て用CSVの例

### 🛠️ 開発者向けドキュメント

**場所**: [`doc/開発メモ/`](./doc/開発メモ/)

- [**開発者向けトラブルシューティング**](./doc/開発メモ/開発者向けトラブルシューティング.md)  
  開発時の問題解決ガイド

- [**Database Design**](./doc/開発メモ/database_design.md)  
  データベース設計の詳細

- [**Automated Testing Guide**](./doc/開発メモ/automated_testing_guide.md)  
  自動テストの実行方法

- [**Internship Test Guide**](./doc/開発メモ/internship_test_guide.md)  
  インターンシップテストの実行ガイド

- [**Mailtrap Setup Guide**](./doc/開発メモ/mailtrap_setup_guide.md)  
  メール送信テスト環境の設定

- [**更新履歴**](./doc/開発メモ/更新履歴.md)  
  システムの変更履歴

- [**実装内容**](./doc/開発メモ/実装内容.md)  
  アプリケーションの機能と特徴の詳細

---

## 🚀 クイックスタート

詳細なセットアップ手順は [開発者向けトラブルシューティング](./doc/開発メモ/開発者向けトラブルシューティング.md) を参照してください。

### 基本手順

```bash
# 依存関係のインストール
composer install
npm install

# 環境ファイルの設定
cp .env.example .env
php artisan key:generate

# データベースのセットアップ
php artisan migrate:fresh --seed

# アセットのビルド
npm run build

# アプリケーションの起動
php artisan serve
```

### 初期ログインアカウント

全ての初期パスワード: **`Passw0rd!`**

- 管理者: `admin@example.com`
- 担任: `teacher1@example.com` 〜 `teacher8@example.com`
- 生徒: `student001@example.com` 〜 `student030@example.com`

詳細は [テストアカウント一覧](./doc/テストアカウント一覧.md) を参照。

---

## 🌐 本番環境

**デプロイURL**: https://contact-book-main1-flsrse.laravel.cloud/

デプロイ方法の詳細は [デプロイ先＆デプロイ手順](./doc/デプロイ先＆デプロイ手順.md) を参照。

---

## 📋 主な機能

### 生徒
- マイ連絡帳の管理（新規作成・編集・提出）
- 提出カレンダーの確認
- 先生からの既読状況確認

### 先生
- 担当クラスの提出状況確認
- 生徒別過去記録の閲覧
- 連絡帳の既読処理

### 管理者
- ユーザー管理（新規作成・編集・削除）
- CSV一括登録
- 生徒在籍割当
- 担任割当
- クラス管理

---

## 📦 技術スタック

- **Laravel**: 12.35.0
- **PHP**: 8.2.12
- **Database**: MySQL / SQLite
- **Frontend**: Bootstrap + Vite

---

## 📖 さらに詳しく

- 利用方法: [`doc/アプリケーションのマニュアル/`](./doc/アプリケーションのマニュアル/)
- 開発情報: [`doc/開発メモ/`](./doc/開発メモ/)

---

## 📄 ライセンス

教育用途のサンプルプロジェクトです。
