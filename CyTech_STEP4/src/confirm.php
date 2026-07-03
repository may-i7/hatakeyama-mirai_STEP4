<?php
//送信されたか確認して受け取る
$name = $_POST['name'] ?? ''; 
$age = $_POST['age'] ?? ''; 
$phone = $_POST['phone'] ?? ''; 
$email = $_POST['email'] ?? ''; 
$address = $_POST['address'] ?? ''; 
$question = $_POST['question'] ?? ''; 
$gender = $_POST['gender'] ?? ''; 

$errors = [];

if (!preg_match('/^[ぁ-んァ-ヶーー-龠a-zA-Z-]+$/u', $name)) {
    $errors[] = '名前はひらがな、カタカナ、漢字、英字のみ使用できます。';
}

if (!filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0, "max_range" => 150]])) {
    $errors[] = '年齢は0から150の間で入力してください。 ';
}

if (!preg_match('/^[0-9-]+$/', $phone)) {
    $errors[] = '電話番号は半角数字とハイフンのみ使用できます。 ';
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
   $errors[] = 'メールアドレスの形式が正しくありません。';
}

if(!preg_match('/^[ぁ-んァ-ヶーー-龠a-zA-Z0-9-]+$/u', $address)) {
   $errors[] = '住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。';
}
?>

<!DOCTYPE html>
<html lang="ja">
<body>
    <?php if (count($errors) > 0): ?>
        <h1>エラーがあります</h1>
        <?php foreach ($errors as $error): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endforeach; ?>
        <a href="form.php">戻る</a>
    <?php else: ?>
        <h1>入力内容確認</h1>
        <p>名前: <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>年齢: <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>電話番号: <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>メール: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>住所: <?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>質問: <?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></p>
        <p>性別: <?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?></p>
        <a href="form.php">戻る</a>
    <?php endif; ?>
</body>
</html>