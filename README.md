# もぎたて

商品管理アプリケーション。商品の一覧・詳細表示、登録・更新・削除、検索、並び替え、ページネーション機能を備える。

## 環境構築

### Dockerビルド

```bash
git clone git@github.com:kenkun098/test.git
cd test
cp .env.example .env
```

依存パッケージのインストール:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php85-composer:latest \
    composer install --ignore-platform-reqs
```

```bash
./vendor/bin/sail up -d
```

### Laravel環境構築

```bash
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
```

## 使用技術(実行環境)

- PHP 8.5.6
- Laravel 13.8
- MySQL 8.4
- Laravel Sail (Docker)
- Vite

## ER図

![ER図](docs/er.png)

## URL

- 開発環境 : http://localhost/