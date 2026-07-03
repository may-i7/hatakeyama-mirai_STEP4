<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>フォームを入力</title>
</head>
<body>
    <div class="container">
        <h1>フォームを入力</h1>
        <form action="confirm.php" method="POST">
            <div>
                <label for="name">名前:</label>
                <input type="text" name="name" id="name" required>
            </div>

            <div>
                <label for="age">年齢:</label>
                <input type="number" name="age" id="age" required>
            </div>

            <div>
                <label for="phone">電話番号:</label>
                <input type="text" name="phone" id="phone">
            </div>

            <div>
                <label for="email">メールアドレス:</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div>
                <label for="address">住所:</label>
                <input type="text" name="address" id="address">
            </div>

            <div>
                <label for="question">質問:</label>
                <textarea name="question" id="question"></textarea>
            </div>

            <div>
                <label for="gender">性別:</label>
                <select name="gender" id="gender">
                  <option value="男性">男性</option>
                  <option value="女性">女性</option>
                  <option value="回答しない">回答しない</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">送信</button>
        </form>     
    </div>
</body>
</html>