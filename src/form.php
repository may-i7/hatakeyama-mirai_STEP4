<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
         <h1 class="form-title">フォーム入力</h1>
    </header>

    <main class="form-container">
        <form action="confirm.php" method="POST">
            <div class="form-group">
                <label for="name">名前:</label>
                <input type="text" id="name" name="name" class="input-field" required>
            </div>

            <div class="form-group">
                <label for="age">年齢:</label>
                <input type="number" id="age" name="age" class="input-field" min="0" max="150" required>
            </div>

            <div class="form-group">
                <label for="phone">電話番号:</label>
                <input type="tel" id="phone" name="phone" class="input-field" pattern="[0-9-]*" title="半角数字とハイフンのみ使用できます" required>
            </div>

            <div class="form-group">
                <label for="email">メールアドレス:</label>
                <input type="email" id="email" name="email" class="input-field" required>
            </div>

            <div class="form-group">
                <label for="address">住所:</label>
                <input type="text" id="address" name="address" class="input-field"  required>
            </div>

            <div class="form-group">
                <label for="question">質問:</label>
                <textarea id="question" name="question" class="input-field"></textarea>
            </div>

            <div class="form-group">
                <label for="gender">性別:</label>
                <select id="gender" name="gender" required> 
                  <option value="男性">男性</option>
                  <option value="女性">女性</option>
                  <option value="その他">その他</option>
                </select>
            </div>

            <div class="button-group">
            <button type="submit" class="submit-btn">送信</button>
            </div>
        </form>     
    </main>
</body>
</html>