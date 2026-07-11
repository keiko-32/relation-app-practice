# relation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。リレーションを使用したブログシステムを作成し、投稿にコメント（1対多）とタグ（多対多）を関連付けました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- MySQL
- Blade
- Eloquent ORM
- Laravel Sail

## 学んだこと

- hasMany・belongsToを使った１対多リレーションの実装
- belongsToManyを使った多対多リレーションの実装
- with()とwithCount()を使った関連データの取得方法
- Tinkerを使ってリレーションの動作確認を行う方法

## 詰まったところ

- commentsテーブルのマイグレーションが実行されておらず、migrate:statusを確認して原因を特定しました。
- Tinkerで変数名を間違えてエラーになったため、変数名を確認しながら実行することの重要性を学びました。
- Controllerでは、一覧画面と詳細画面で取得するデータの違い（get()とfindOrFail())を理解しました。

## 動作確認

```bash
sail up -d
sail artisan migrate
```

ブラウザで以下にアクセス
http://localhost/posts

以下の内容を確認しました。

- 投稿一覧、投稿詳細が表示される
- 投稿に紐づくタグ、コメント一覧・コメント数が表示される
- タグによる投稿の絞り込みができる

## 動作画面

### 投稿一覧

![投稿一覧画面](images/posts-index.png)

### 投稿詳細

![投稿詳細画面](images/posts-show.png)
