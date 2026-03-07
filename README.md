# wp-playground-template

WordPress Playground CLI を使ったローカル開発環境テンプレート

@see https://wordpress.github.io/wordpress-playground/

## 必要なもの

- [mise](https://mise.jdx.dev/)（Node.js・pnpm のバージョン管理）

## セットアップ

```bash
mise install   # Node.js 24.x, pnpm 10 を自動インストール
pnpm install
```

## コマンド

| コマンド                | 内容                                                |
| ----------------------- | --------------------------------------------------- |
| `pnpm dev`              | Playground + Vite（CSS ウォッチ）同時起動（mprocs） |
| `pnpm run playground`   | Playground 単体起動                                 |
| `pnpm run build`        | 全パッケージ本番ビルド                              |
| `pnpm run lint`         | 全パッケージ lint（ESLint）                         |
| `pnpm run lint:fix`     | 全パッケージ lint 自動修正                          |
| `pnpm run format`       | 全パッケージ format（Prettier）                     |
| `pnpm run format:check` | 全パッケージ format チェック                        |
| `pnpm run clean`        | DB リセット（次回起動時に再初期化）                 |

## 構成

```
├── blueprint.json                   # WordPress 初期状態定義（PHP 8.3 / WP latest）
├── mprocs.yaml                      # dev 時の並列プロセス定義
├── lefthook.yml                     # pre-commit フック（lint + format チェック）
├── pnpm-workspace.yaml
└── wp-content/
    └── themes/my-theme/
        ├── src/main.css             # Tailwind CSS v4
        ├── dist/                    # Vite ビルド出力
        ├── templates/               # ブロックテンプレート
        ├── parts/                   # テンプレートパーツ
        ├── front-page.php           # フロントページテンプレート
        ├── functions.php
        ├── theme.json
        ├── style.css
        ├── vite.config.ts
        └── package.json
```

## 技術スタック

- **WordPress Playground CLI** — ブラウザベースの WP ランタイム（PHP 8.3）
- **Tailwind CSS v4** — ユーティリティファースト CSS
- **Vite** — CSS ビルド & HMR
- **ESLint + Prettier** — コード品質
- **Lefthook** — Git pre-commit フック
- **mprocs** — 開発時の並列プロセス管理

## 永続化

`wp-content/` 配下がローカルにマウントされるため、DB・プラグイン・アップロードはセッション間で永続化される。`pnpm run clean` で DB をリセットできる。

## カスタマイズ

- **テーマ名の変更**: `wp-content/themes/my-theme/` をリネームし、`blueprint.json` の `themeFolderName` と `style.css` を更新する
- **プラグインの追加**: `blueprint.json` の `steps` に `installPlugin` ステップを追加する
- **WordPress 初期設定**: `blueprint.json` の `setSiteOptions` でサイト名などを変更する
