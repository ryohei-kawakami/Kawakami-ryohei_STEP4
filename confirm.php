<?php
$name = $_POST['name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST["address"];
$question = $_POST['question'];
$gender = $_POST['gender'];

$errors = [];

if (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z]+$/u', $name)) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

if ($age < 0 || $age > 150) {
    $errors[] = "年齢は0から150の間で入力してください。";
}

if (!preg_match('/^[0-9-]+$/', $phone)) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}

if (!preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9-]+$/u', $address)) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。";
}

?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>入力内容確認</title>
    </head>
<body>

<?php if (!empty($errors)): ?>

    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>

    <h1>入力内容確認</h1>

    <p>名前: <?php echo $name; ?></p>
    <p>年齢: <?php echo $age; ?></p>
    <p>電話番号: <?php echo $phone; ?></p>
    <p>メールアドレス: <?php echo $email; ?></p>
    <p>住所: <?php echo $address; ?></p>
    <p>質問: <?php echo $question; ?></p>
    <p>性別: <?php echo $gender; ?></p>

<?php endif; ?>

</body>
</html>    