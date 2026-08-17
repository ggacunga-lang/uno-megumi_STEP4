<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>フォーム入力</title>
</head>
<body>

<div class="container">
    <h1>フォーム入力</h1>

    <div class="form-box">

        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endforeach; ?>
        <?php endif; ?>

        <form action="confirm.php" method="post">

            <div class="form-group">
                <label for="name">名前:</label>
                <input type="text" id="name" name="name"
                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="age">年齢:</label>
                <input type="number" id="age" name="age"
                    value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="phone">電話番号:</label>
                <input type="text" id="phone" name="phone"
                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="email">メールアドレス:</label>
                <input type="email" id="email" name="email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="address">住所:</label>
                <input type="text" id="address" name="address"
                    value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="question">質問:</label>
                <input type="text" id="question" name="question"
                    value="<?php echo isset($_POST['question']) ? htmlspecialchars($_POST['question']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="gender">性別:</label>
                <select id="gender" name="gender">
                    <option value="男性" <?php echo (isset($_POST['gender']) && $_POST['gender'] === '男性') ? 'selected' : ''; ?>>男性</option>
                    <option value="女性" <?php echo (isset($_POST['gender']) && $_POST['gender'] === '女性') ? 'selected' : ''; ?>>女性</option>
                    <option value="その他" <?php echo (isset($_POST['gender']) && $_POST['gender'] === 'その他') ? 'selected' : ''; ?>>その他</option>
                </select>
            </div>

            <button type="submit" class="btn">送信</button>

        </form>
    </div>
</div>

</body>
</html>
