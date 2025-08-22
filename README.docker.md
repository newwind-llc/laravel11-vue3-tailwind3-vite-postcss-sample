# Docker Setup

## 前提条件
- Docker Desktop がインストールされていること
- Git がインストールされていること

## セットアップ手順

1. **リポジトリをクローン**
   ```bash
   git clone <repository-url>
   cd laravel11-vue3-tailwind3-vite-postcss-sample
   ```

2. **Docker環境設定ファイルを作成**
   ```bash
   cp .env.docker.example .env.docker
   ```
   
   `.env.docker` でドメイン名を設定してください：
   ```
   NGINX_SERVER_NAME=YOUR_LOCAL_DOMAIN
   ```

3. **hostsファイルを編集**
   
   **macOS/Linux:**
   ```bash
   sudo vim /etc/hosts
   ```
   
   **Windows:**
   ```
   C:\Windows\System32\drivers\etc\hosts
   ```
   
   以下の行を追加：
   ```
   127.0.0.1 YOUR_LOCAL_DOMAIN
   ```

4. **Dockerコンテナを起動**
   ```bash
   docker-compose up -d
   ```

5. **Laravel初期設定**
   ```bash
   # Composerの依存関係をインストール
   docker-compose exec app composer install
   
   # .envファイルを作成
   docker-compose exec app cp .env.example .env
   
   # アプリケーションキーを生成
   docker-compose exec app php artisan key:generate
   
   # データベースマイグレーション
   docker-compose exec app php artisan migrate
   ```

6. **Node.js依存関係のインストール**
   ```bash
   docker-compose exec vite npm install
   ```

## アクセス
- **Webアプリケーション**: http://YOUR_LOCAL_DOMAIN
- **Vite開発サーバー**: http://localhost:5173

## 開発時のコマンド

```bash
# ログを確認
docker-compose logs -f

# コンテナに入る
docker-compose exec app bash
docker-compose exec vite sh

# コンテナを停止
docker-compose down

# コンテナを完全削除（データも削除）
docker-compose down -v
```

## トラブルシューティング

### ポートが使用中の場合
```bash
# 使用中のポートを確認
lsof -i :80
lsof -i :3306
lsof -i :6379

# 既存のサービスを停止してから再度実行
```

### 権限エラーの場合
```bash
# storage/bootstrap権限を修正
docker-compose exec app chmod -R 775 storage
docker-compose exec app chmod -R 775 bootstrap/cache
```