# 勤怠管理アプリ（attendance-app）

## アプリケーション概要

一般ユーザーの勤怠情報の登録・管理と、
管理者による勤怠情報の確認・修正・承認を目的とした
勤怠管理アプリケーションです。

COACHTECHの模擬案件として開発しています。

現在は開発途中であり、認証機能、データベース設計、
各種画面の作成を中心に実装しています。

## 環境構築

### 前提条件

- Git
- Docker Desktop
- Docker Compose
- Composer
- PHP 8.2（ホスト側でComposerを実行する場合）

### 1. リポジトリのクローン

```bash
git clone https://github.com/Ayumi1809/attendance-app.git
cd attendance-app
```

### 2. 環境設定ファイルの作成

```bash
cp .env.example .env
```

### 3. 環境変数の設定

.envファイルの該当項目を以下の内容に変更してください。

```env
APP_NAME=AttendanceApp
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8081

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

APP_PORT=8081
FORWARD_DB_PORT=3307

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

FORWARD_MAILPIT_PORT=1026
FORWARD_MAILPIT_DASHBOARD_PORT=8026

VITE_PORT=5174
```

※DB_PASSWORDはローカル開発用の設定例です。
compose.yamlの設定と一致するように設定してください。

### 4. Composerパッケージのインストール

```bash
composer install
```

### 5. Dockerコンテナの起動

Linux / WSL2環境では、コンテナ内のユーザー権限を
設定するため、以下のコマンドを実行してください。

```bash
export WWWUSER=$(id -u)
export WWWGROUP=$(id -g)
```

Dockerコンテナを起動します。

```bash
docker compose up -d
```

### 6. アプリケーションキーの生成

```bash
docker compose exec laravel.test php artisan key:generate
```

### 7. マイグレーションの実行

```bash
docker compose exec laravel.test php artisan migrate
```

マイグレーションの実行状態を確認する場合

```bash
docker compose exec laravel.test php artisan migrate:status
```

### 8. フロントエンドのパッケージインストール

```bash
docker compose exec laravel.test npm ci
```

### 9. フロントエンドのビルド

```bash
docker compose exec laravel.test npm run build
```

### 10. アプリケーションへのアクセス

ブラウザで以下のURLにアクセスしてください。

http://localhost:8081/

### Dockerコンテナの停止

```bash
docker compose down
```

## 使用技術

### バックエンド

- PHP 8.2.34
- Laravel 10.50.3
- Laravel Fortify 1.36.2
- Laravel Sanctum 3.3.3

### フロントエンド

- HTML
- CSS
- Blade
- Vite

### データベース

- MySQL 8.4.11

### 開発環境

- Docker
- Docker Compose
- Laravel Sail 1.68.0
- phpMyAdmin
- Mailpit
- Ubuntu / WSL2
- Visual Studio Code

### テスト

- PHPUnit 10.5.66

### バージョン管理

- Git
- GitHub

※上記のバージョンは2026年12月3日時点の
開発環境で確認したものです。

## ER図

ER図は以下のファイルに記載しています。

[ER図（er.drawio）](./er.drawio)

draw.ioまたはdiagrams.netで確認できます。

### 主要テーブル

| テーブル名 | 概要 |
| --- | --- |
| users | ユーザー情報 |
| attendance_records | 勤怠情報 |
| breaks | 休憩時間情報 |
| applications | 勤怠修正申請情報 |
| application_breaks | 休憩時間の修正申請情報 |

## 機能概要

以下は本アプリケーションの実装予定を含む機能一覧です。

### 一般ユーザー機能

- 会員登録
- ログイン
- ログアウト
- メール認証
- 勤怠打刻
- 出勤・退勤時間の登録
- 休憩開始・終了時間の登録
- 勤怠一覧の確認
- 勤怠詳細の確認
- 勤怠修正申請
- 修正申請一覧の確認

### 管理者機能

- 管理者ログイン
- 管理者ログアウト
- 日次勤怠一覧の確認
- 勤怠詳細の確認・修正
- スタッフ一覧の確認
- スタッフ別月次勤怠一覧の確認
- 修正申請一覧の確認
- 修正申請の承認

### 応用機能

- メール認証
- CSV出力
- マイ勤怠レポート
- 勤怠情報API

## 実装状況

2026年12月3日時点の実装状況です。

### 実装済み・作成済み

- ER図の作成
- データベース設計
- マイグレーションファイルの作成
- モデルの作成
- モデルのリレーション設定
- Laravel Fortifyの導入
- 一般ユーザーの会員登録機能
- 一般ユーザーのログイン機能
- 一般ユーザーのログアウト機能
- 会員登録・ログイン時のバリデーション
- 認証済みユーザーの勤怠打刻画面へのアクセス制御
- 勤怠打刻画面への日付・時刻の表示処理
- 一般ユーザー用Bladeテンプレートの作成
- 管理者用Bladeテンプレートの作成
- 各画面のCSS作成
- 認証機能のテストコード作成

### 実装途中・今後の実装予定

- メール認証機能の最終確認
- 勤務ステータスの動的判定
- 出勤・退勤処理
- 休憩開始・終了処理
- 勤怠情報のデータベースへの保存
- 勤怠一覧・詳細機能
- 勤怠修正申請機能
- 修正申請一覧機能
- 管理者認証機能
- 管理者による勤怠管理機能
- スタッフ別勤怠管理機能
- 修正申請の承認機能
- CSV出力機能
- マイ勤怠レポート機能
- 勤怠情報API
- 各機能のテストおよび動作確認

※現在、勤怠打刻画面の勤務ステータスは
「勤務外」の固定表示となっています。

※本アプリケーションは開発途中です。
画面が作成されている機能についても、
データベースとの連携や処理が未実装の場合があります。

## テスト

PHPUnitを使用してテストを行います。

### テスト用データベースの準備

Laravel Sailの初期化スクリプトにより、
MySQLの初回初期化時にテスト用データベースが
作成される構成となっています。

- データベース名：testing
- 接続ユーザー：sail

testingデータベースが存在しない場合は、
phpMyAdminなどを使用して作成し、
接続ユーザーに必要な権限を付与してください。

テスト実行前に、開発用データベースではなく
テスト専用データベースに接続することを確認してください。

### 会員登録テスト

```bash
docker compose exec -e APP_ENV=testing -e DB_CONNECTION=mysql -e DB_DATABASE=testing laravel.test php artisan test tests/Feature/Auth/RegisterTest.php
```

### ログインテスト

```bash
docker compose exec -e APP_ENV=testing -e DB_CONNECTION=mysql -e DB_DATABASE=testing laravel.test php artisan test tests/Feature/Auth/LoginTest.php
```

### ログアウトテスト

```bash
docker compose exec -e APP_ENV=testing -e DB_CONNECTION=mysql -e DB_DATABASE=testing laravel.test php artisan test tests/Feature/Auth/LogoutTest.php
```

### 認証機能のテストをまとめて実行

```bash
docker compose exec -e APP_ENV=testing -e DB_CONNECTION=mysql -e DB_DATABASE=testing laravel.test php artisan test tests/Feature/Auth
```

### 全テストの実行

```bash
docker compose exec -e APP_ENV=testing -e DB_CONNECTION=mysql -e DB_DATABASE=testing laravel.test php artisan test
```

## URL

### アプリケーション

| 画面 | URL |
| --- | --- |
| トップページ | http://localhost:8081/ |
| 会員登録 | http://localhost:8081/register |
| ログイン | http://localhost:8081/login |
| 勤怠打刻画面 | http://localhost:8081/attendance |

※勤怠打刻画面へのアクセスにはログインが必要です。

### 開発用サービス

| サービス | URL |
| --- | --- |
| phpMyAdmin | http://localhost:8082/ |
| Mailpit | http://localhost:8026/ |

### ポート番号

| サービス | ホスト側 | コンテナ側 |
| --- | --- | --- |
| Laravel | 8081 | 80 |
| MySQL | 3307 | 3306 |
| phpMyAdmin | 8082 | 80 |
| Mailpit SMTP | 1026 | 1025 |
| Mailpit Web UI | 8026 | 8025 |
| Vite | 5174 | 5174 |

## GitHub

https://github.com/Ayumi1809/attendance-app
