<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>フォーム入力</title>
</head>
<body>

<div class="form-group">
  <h1>お問い合わせフォーム</h1>

    <form>
        <label>名前：</label>
        <input type="name">
        <label>年齢：</label>
        <input type="number">
        <label>電話番号：</label>
        <input type="tel">
       <label>メールアドレス：</label>
        <input type="email">
        <label>住所：</label>
        <input type="address">
        <label>質問：</label>
        <input type="text">
        <label>性別：</label>
        <select name="gender">
            <option value="male">男性</option>
            <option value="female">女性</option>
        </select>
        <button type="submit">送信</button>
    </form>

</body>
</html>
