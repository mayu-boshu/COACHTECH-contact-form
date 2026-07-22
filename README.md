## アプリケーション名

**COACHTECHお問い合わせフォーム**

## 概要

お問い合わせフォーム・管理画面システムを作成しました。

## 機能一覧

**お問い合わせ機能**

- お問い合わせ入力・確認・完了画面
- **ユーザー認証機能**
    - 会員登録・ログイン・ログアウト
- **管理画面機能**
    - お問い合わせ一覧表示・検索・詳細表示・削除
    - タグ管理機能（追加・編集・削除）
    - CSVエクスポート機能

## 環境構築手順

### Laravel 10.x を指定してプロジェクトを作成

docker run --rm \
 -u "$(id -u):$(id -g)" \
 -v "$(pwd):/var/www/html" \
 -w /var/www/html \
 -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
 laravelsail/php82-composer:latest \
 composer create-project laravel/laravel:^10.0 contact-form-app

プロジェクト作成後、contact-form-app ディレクトリに移動し、Laravel Sailをインストールします。

### プロジェクトディレクトリに移動

cd contact-form-app

### Laravel Sailをインストール

docker run --rm \
 -u "$(id -u):$(id -g)" \
 -v "$(pwd):/var/www/html" \
 -w /var/www/html \
 -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
 laravelsail/php82-composer:latest \
 composer require laravel/sail --dev

### Sailの設定ファイルをパブリッシュ（MySQLを選択）

docker run --rm \
 -u "$(id -u):$(id -g)" \
 -v "$(pwd):/var/www/html" \
 -w /var/www/html \
 -e COMPOSER_CACHE_DIR=/tmp/composer_cache \
 laravelsail/php82-composer:latest \
 php artisan sail:install --with=mysql

### .env ファイルの設定

.env ファイルを開き、データベース接続情報が以下と一致していることを確認します。

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

重要: DB_HOST は localhost や 127.0.0.1 ではなく、Dockerコンテナ名である mysql を指定します。

### フロントエンドのセットアップ (Vite & Tailwind CSS)

本プロジェクトでは、フロントエンドのスタイリングにTailwind CSSを使用します。

1. NPM依存パッケージのインストール

    > 重要: sail npm install を実行する前に、必ずSailコンテナが起動していることを確認してください。
    > sail npm install

2. Tailwind CSSのインストール
   sail npm install -D tailwindcss@^3.4.0 postcss autoprefixer
   sail npm install alpinejs

3. 設定ファイルの生成
   sail npx tailwindcss init -p

4. Tailwind CSSのテンプレートパス設定
   tailwind.config.js を開き、以下のように設定します。
   /** @type {import("tailwindcss").Config} \*/
   export default {
   content: [
   "./resources/**/_.blade.php",
   "./resources/\*\*/_.js",
   "./resources/\*_/_.vue",
   ],
   theme: {
   extend: {},
   },
   plugins: [],
   }

5. 提供リポジトリのresourcesディレクトリと入れ替え
   以下のリポジトリをクローンし、resourcesディレクトリを丸ごと入れ替えます。
   git clone https://github.com/coachtech-prepared-file/Preparedblade-ConfirmationTest-ContactForm.git

入れ替え手順:
① Finderでプロジェクトフォルダを開きます。
open .
② プロジェクト内の resources フォルダを削除します。
③ クローンしたリポジトリ内の resources フォルダをプロジェクト直下にコピーします。

※コマンド操作に慣れている場合は rm -rf と cp -r でも可能ですが、誤削除を防ぐためFinderでの操作を推奨します。

6. Vite開発サーバーの起動
   sail npm run dev
   注意: sail npm run dev は実行したままにしておく必要があります。

### phpMyAdminの追加

compose.yaml を開き、mysql サービスの後に以下の設定を追加してください。

compose.yaml に追加する内容:

    phpmyadmin:
        image: 'phpmyadmin:latest'
        ports:
            - '${FORWARD_PHPMYADMIN_PORT:-8080}:80'
        environment:
            PMA_HOST: mysql
            PMA_USER: '${DB_USERNAME}'
            PMA_PASSWORD: '${DB_PASSWORD}'
        networks:
            - sail
        depends_on:
            - mysql

### Sailをバックグラウンドで起動

./vendor/bin/sail up -d

### エイリアスを設定して 'sail' だけでコマンドを実行できるようにする

echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.zshrc

### または bash の場合

### echo "alias sail='[ -f sail ] && bash sail || bash vendor/bin/sail'" >> ~/.bashrc

### シェルを再起動するか、新しいターミナルを開いてエイリアスを有効にする

exec $SHELL

### アプリケーションキーの生成

ルートで以下のコマンドを実行する
sail artisan key:generate

### データベースのマイグレーションと初期データ投入

以下のコマンドでテーブルを作成し、初期データを投入します。
sail artisan migrate --seed

※既存のデータベースをリセットしたい場合は以下を実行してください。
sail artisan migrate:fresh --seed

## 使用技術

- **PHP**: 8.2
- **Laravel**: 10.x
- **DB**: MySQL 8.0
- **Webサーバー**: Nginx
- **フロントエンド**: Vite, Tailwind CSS (^3.4.0)
- **開発環境**: Docker (Laravel Sail), phpMyAdmin

## URL

お問い合わせフォーム(http://localhost/contacts)

管理者登録(http://localhost/register)

管理者ログイン(http://localhost/login)

## ER図

![ER図](docs/er-diagram1.png)

## 作成者

房州 真優
