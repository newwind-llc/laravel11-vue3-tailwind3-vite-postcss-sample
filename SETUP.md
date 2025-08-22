# Laravel + Vue.js Docker環境 セットアップ手順

## 前提条件
- Docker Desktop がインストールされていること
- Git がインストールされていること

## 1. プロジェクトのクローンと初期設定

```bash
# リポジトリをクローン
git clone <repository-url>
cd laravel11-vue3-tailwind3-vite-postcss-sample

# Docker環境設定ファイルを作成
cp .env.docker.example .env.docker
```

## 2. ドメイン設定

### .env.dockerファイルを編集
```bash
# お好みのローカルドメインに変更
NGINX_SERVER_NAME=YOUR_LOCAL_DOMAIN
```

### hostsファイルを編集

**macOS/Linux:**
```bash
sudo vim /etc/hosts
```

**Windows:**
管理者権限でメモ帳を開き、以下のファイルを編集：
```
C:\Windows\System32\drivers\etc\hosts
```

以下の行を追加：
```
127.0.0.1 YOUR_LOCAL_DOMAIN
```

## 3. Docker環境の起動

```bash
# Dockerコンテナをバックグラウンドで起動（自動で全ての設定が完了します）
docker compose up -d --build

# 起動状況を確認
docker compose ps
```

**🎉 これで完了です！**

Docker起動時に以下が自動実行されます：
- Composerの依存関係インストール
- Laravel環境設定（.env作成、キー生成、ストレージリンク）
- データベース設定（MySQL接続、Redis設定）
- データベースマイグレーション
- Node.js依存関係インストール
- Vite開発サーバー起動

## 4. アクセス確認

### Webアプリケーション
- URL: http://YOUR_LOCAL_DOMAIN
- Laravelのウェルカムページが表示されます

### Vite開発サーバー（ホットリロード）
- URL: http://localhost:5173
- Vue.jsコンポーネントの変更が即座に反映されます

## 5. 開発時の便利なコマンド

### コンテナの状態確認
```bash
# 全コンテナの状態確認
docker compose ps

# ログをリアルタイム表示
docker compose logs -f

# 特定のサービスのログを確認
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f mysql
```

### コンテナに入る
```bash
# Laravelアプリケーションコンテナ
docker compose exec app bash

# Viteコンテナ
docker compose exec vite sh

# MySQLコンテナ
docker compose exec mysql mysql -u laravel -p laravel
```

### Laravel開発コマンド
```bash
# Artisanコマンド実行
docker compose exec app php artisan migrate
docker compose exec app php artisan make:controller UserController
docker compose exec app php artisan route:list

# Composerコマンド実行
docker compose exec app composer require package-name
docker compose exec app composer update
```

### フロントエンド開発コマンド
```bash
# npm/yarn コマンド実行
docker compose exec vite npm install package-name
docker compose exec vite npm run build

# Viteの設定変更後の再起動
docker compose restart vite
```

## 6. 停止・削除コマンド

```bash
# コンテナを停止
docker compose down

# コンテナとボリュームを完全削除（データも削除される）
docker compose down -v

# イメージも含めて完全削除
docker compose down -v --rmi all
```

## トラブルシューティング

### ポートが既に使用されている場合
```bash
# 使用中のポートを確認
lsof -i :80
lsof -i :3306
lsof -i :6379
lsof -i :5173

# 他のサービスを停止してから再実行
```

### データベース接続エラーの場合
```bash
# MySQLログを確認
docker compose logs mysql

# アプリケーションを再起動
docker compose restart app
```

### Viteが起動しない場合
```bash
# Viteログを確認
docker compose logs vite

# Viteコンテナを再起動
docker compose restart vite
```

### 完全リセットが必要な場合
```bash
# 全てを削除して再構築
docker compose down -v --rmi all
docker compose up -d --build
```

## 完了！

これで Laravel + Vue.js + Docker 環境が完全にセットアップされました。
- **メインアプリケーション**: http://YOUR_LOCAL_DOMAIN
- **開発サーバー**: http://localhost:5173