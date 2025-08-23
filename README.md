# 確認テスト 3 PiGLy

### 環境構築

#### Docker ビルド

1. ファイルをクローン
   > git clone git@github.com:yuho-komahashi/test\_\_pigly.git
1. DockerDesktop 起動
1. docker-compose up -d --build

#### Laravel 環境構築

1. docker-compose exec php bash
1. composer install
1. 「.env.example」ファイルをコピーして「.env」ファイル作成、または新しく.env ファイルを作成
   > cp .env.example .env
1. 「.env」ファイルを以下に編集
   > DB_CONNECTION=mysql
   > DB_HOST=mysql
   > DB_PORT=3306
   > DB_DATABASE=laravel_db
   > DB_USERNAME=laravel_user
   > DB_PASSWORD=laravel_pass
1. アプリケーションキーの作成
   > php artisan key:generate
1. マイグレーションの実行
   > php artisan migrate
1. シーディングの実行
   > php artisan db:seed

### 使用技術(実行環境)

- Laravel 8
- PHP 8.1
- Mysql 8.0.26

### ER 図

![ER図](images/er.png)

### URL

- 開発環境：http://localhost/
- phpMyAdmin：http://localhost:8080/

### 制作ページ

- 管理画面：http://localhost/weight_logs
- 体重登録：http://localhost/weight_logs/create
- 体重検索：http://localhost/weight_logs/search ※未制作・未実装
- 体重詳細：http://localhost/weight_logs/{weightLogId}
- 体重更新：http://localhost/weight_logs/{weightLogId}/update
- 体重削除：http://localhost/weight_logs/{weightLogId}/delete ※削除ボタンは設置済、未実装
- 目標設定：http://localhost/weight_logs/goal_setting ※表示のみ、未実装
- 会員登録：http://localhost/register/step1
- 初期目標体重登録：http://localhost/register/step2
- ログイン：http://localhost/login
- ログアウト：http://localhost/logout

##### ログイン情報（ユーザー ID：1）

- メールアドレス：hanako@sample.com
- パスワード：password

#### 未実装項目

##### 管理画面

- 日付による検索は未実装、検索後のページも未着手（view もなし）
- ページネーションは設置済みですが、デフォルトのままです

##### 体重更新画面

- 削除ボタン設置済、未実装

##### 初期目標体重登録ページ

- view ファイル作成済：未実装
