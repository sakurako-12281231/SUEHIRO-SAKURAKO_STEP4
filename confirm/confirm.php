<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
    <link rel="stylesheet" href= "style.css">
</head>
<body>
<?php
 $name = $_POST['name'] ?? '';
 $age = $_POST['age'] ?? '';
 $phone = $_POST['phone'] ?? '';
 $email = $_POST['email'] ?? '';
 $address = $_POST['address'] ?? '';
 $errors = [];

 if(!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z\s]+$/u', $name)) {
     $errors[] = "名前の形式が正しくありません";
 }
 if(!is_numeric($age) || $age < 0 || $age > 150) {
     $errors[] = "年齢は0~150で入力してください";
 }
 if(!preg_match('/^[0-9\-]+$/', $phone)) {
        $errors[] = "電話番号の形式が正しくありません";
 }
 if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "メールアドレスの形式が正しくありません";
 }
 if(!preg_match('/^[ぁ-んァ-ン一-龥a-zA-Z0-9ー\-\s]+$/u', $address)) {
        $errors[] = "住所の形式が正しくありません";
 }
 if(!isset($gender)) {
    $errors[] = "性別を選択してください";
}

if(empty($errors)) {
    echo "<h1>送信内容確認</h1>";
    echo "名前: " . htmlspecialchars($name) . "<br>";
    echo "年齢: " . htmlspecialchars($age) . "<br>";
    echo "電話番号: " . htmlspecialchars($phone) . "<br>";
    echo "メールアドレス: " . htmlspecialchars($email) . "<br>";
    echo "住所: " . htmlspecialchars($address) . "<br>";
    echo "性別: " . htmlspecialchars($gender) . "<br>";
)
} else {
    foreach($errors as $error) {
        echo '<p>' .htmlspecialchars($error, ENT_QUOTES, 'UTF-8') .'</p>';
    }
        echo "<a href='form.php'>戻る</a>";
    }   
    ?>
</body>
</html>
