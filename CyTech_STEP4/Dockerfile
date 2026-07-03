FROM php:8.2.31-apache
COPY src/. /var/www/html/


    $name = $_POST['name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $question = $_POST['question'];
    $gender = $_POST['gender'];

    // 受け取ったデータを表示する
    echo "名前: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "年齢: " . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "電話番号: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "メールアドレス: ". htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "住所: " . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "質問: " . htmlspecialchars($question, ENT_QUOTES, 'UTF-8') . "<br>";
    echo "性別: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "<br>";
    ?>