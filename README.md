# debugging-app-practice

## 概要
COACHTECH 教材 Tutorial 10-4「デバッグ ハンズオン演習」で作成した成果物です。
任意のエラーを組み込んだユーザー登録フォームにログインし、表示されたエラーに対して、デバッグツールdd()を利用してエラー内容の表示これを元に処理を行った。また、ログの履歴をlog::infoで確認できることを確認し、ミドルウェアに保存した。

## 使用技術
- PHP 8.x
- Laravel 10.x
- デバッグツール（`dd()`, `dump()`, `Log` ファサード）
  ミドルウェア

## 学んだこと
- dd()やlog::info()を使った場合のそれぞれの定義方法。（コントローラーやモデルに実装する必要性）また、全体に対してか部分的なのか等、目的に合わせてこれらを選択し使い分けることについて学んだ。
-
## 動作確認
・スタータキットのコピーを行い、指定のURLにアクセス
（http://localhost/users/create）

・ユーザー登録を行った際のエラー表示から$fillable処理が実装されていない事が原因の可能性を特定。
Add [name]to fillable property to arrow mass assingment on[App\Models\User]

・UserController.phpに$fillable処理を実装。

・指定のURLに再度アクセスし登録を行い、予定通りに処理が実行された事を確認。(php artisan tinker)でデータが保存されている事も確認。

![スクリーンショット1](docs/images/screenshot1.png)
![スクリーンショット2](docs/images/screenshot2.png)
![スクリーンショット3](docs/images/screenshot3.png)
![スクリーンショット4](docs/images/screenshot4.png)
![スクリーンショット5](docs/images/screenshot5.png)
