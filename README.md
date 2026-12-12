# validation-app-practice

## 概要

COACHTECH 教材 Tutorial 9-6「バリデーション ハンズオン演習」で作成した成果物です。
日本語エラーメッセージを備えた「ユーザー登録フォームを」作成しました。

## 使用技術

- PHP 8.x
- Laravel 10.x
- FormRequest / バリデーションルール

## 学んだこと

- エラーメッセージの日本語化と、フィールド毎にカスタムすること
- $request->validate()使用したバリデーションルールの指定方法

## 動作確認

- `validation-app-practice` ディレクトリで `./vendor/bin/sail up -d` を実行して環境を起動する
- `http://localhost/register` にアクセスし、ユーザー登録フォームが表示されることを確認する
- 未入力や不正な値(メールの形式違い、パスワードが一致しない、文字数が指定数より超えるなど)で送信して、日本語のエラーメッセージが赤い文字で表示される事を確認する
- 有効な値を入力して送信して、緑色の登録完了画面が表示されるのを確認する

## スクリーンショット

<img width="1470" height="956" alt="スクリーンショット 2026-12-12 8 11 42" src="https://github.com/user-attachments/assets/f334af39-6cd3-4a5c-b5ae-3d67d2229166" />
<img width="1470" height="956" alt="スクリーンショット 2026-12-12 8 15 14" src="https://github.com/user-attachments/assets/d4acf770-3a38-407f-a29a-58422acd0582" />
