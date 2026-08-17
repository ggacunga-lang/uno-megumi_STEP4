<?php

$name     = isset($_POST['name'])     ? htmlspecialchars($_POST['name'])     : '';
$age      = isset($_POST['age'])      ? htmlspecialchars($_POST['age'])      : '';
$phone    = isset($_POST['phone'])    ? htmlspecialchars($_POST['phone'])    : '';
$email    = isset($_POST['email'])    ? htmlspecialchars($_POST['email'])    : '';
$address  = isset($_POST['address'])  ? htmlspecialchars($_POST['address'])  : '';
$question = isset($_POST['question']) ? htmlspecialchars($_POST['question']) : '';
$gender   = isset($_POST['gender'])   ? htmlspecialchars($_POST['gender'])   : '';

$errors = [];

if ($name === '') {
    $errors[] = "名前を入力してください。";
} elseif (!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z]+$/u', $name)) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

if ($age === '') {
    $errors[] = "年齢を入力してください。";
} elseif (!is_numeric($age) || (int)$age < 0 || (int)$age > 150) {
    $errors[] = "年齢は0から150の間で入力してください。";
}

if ($phone === '') {
    $errors[] = "電話番号を入力してください。";
} elseif (!preg_match('/^[0-9\-]+$/', $phone)) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}

if ($email === '') {
    $errors[] = "メールアドレスを入力してください。";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}

if ($address === '') {
    $errors[] = "住所を入力してください。";
} elseif (!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z0-9\-]+$/u', $address)) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。";
}

if (!empty($errors)) {
    include 'form.php';
    exit;
}

?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>入力内容確認</title>
</head>
<body>

<div class="container">
    <h1>入力内容確認</h1>

    <div class="form-box">
        <p><strong>名前:</strong> <?php echo $name; ?></p>
        <p><strong>年齢:</strong> <?php echo $age; ?></p>
        <p><strong>電話番号:</strong> <?php echo $phone; ?></p>
        <p><strong>メールアドレス:</strong> <?php echo $email; ?></p>
        <p><strong>住所:</strong> <?php echo $address; ?></p>
        <p><strong>質問:</strong> <?php echo $question; ?></p>
        <p><strong>性別:</strong> <?php echo $gender; ?></p>
    </div>
</div>

</body>
</html>
