# wp-playground-template

WordPress Playground CLI を使ったローカル開発環境。PHP や MySQL のインストールは不要。

@see https://wordpress.github.io/wordpress-playground/

## 必要なもの

- [mise](https://mise.jdx.dev/)（Node.js・pnpm のバージョン管理）

## セットアップ

```bash
mise install   # Node.js, pnpm を自動インストール
pnpm install
```

## コマンド

| コマンド | 内容 |
|---|---|
| `pnpm dev` | Playground + CSS ウォッチ同時起動 |
| `pnpm run build` | 本番ビルド |
| `pnpm run lint` | 全パッケージ lint |
| `pnpm run format` | 全パッケージ format |
| `pnpm run clean` | DB リセット（次回起動時に再初期化） |

## 構成

```
├── blueprint.json                   # WordPress 初期状態定義
├── pnpm-workspace.yaml
└── wp-content/
    └── themes/my-theme/
        ├── src/main.css             # Tailwind CSS v4
        ├── dist/                    # ビルド出力
        ├── templates/               # ブロックテンプレート
        ├── parts/                   # テンプレートパーツ
        ├── functions.php
        ├── theme.json
        └── style.css
```

## 永続化

`wp-content/` 配下がローカルにマウントされるため、DB・プラグイン・アップロードはセッション間で永続化される。`pnpm run clean` で DB をリセットできる。
