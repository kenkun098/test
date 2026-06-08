# もぎたて

商品管理アプリケーション。商品の一覧・詳細表示、登録・更新・削除、検索、並び替え、ページネーション機能を備える。

## 使用技術

- PHP 8.5
- Laravel 13
- MySQL 8.4
- Laravel Sail (Docker)
- Vite

## 環境構築

```bash
git clone git@github.com:kenkun098/test.git
cd test
```

### .env の準備

```bash
cp .env.example .env
```

### 依存パッケージのインストール

Sail 起動前に composer をインストール:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install --ignore-platform-reqs
```

### コンテナの起動

```bash
./vendor/bin/sail up -d
```

### アプリケーションキーの生成・マイグレーション

```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

## 使用方法

ブラウザで http://localhost にアクセス。

## ER図

![ER図](docs/er.png)