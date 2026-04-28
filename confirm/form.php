< DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>
    <link rel="stylesheet" href="style.css">
</head> 
<body>
    <div class="container">
     <h1>フォーム入力</h1>
     <form action="confirm.php" method="post">
     <div class="form-item">
     <label for="name">名前</label>
     <input type="text" id="name" name="name" required>
    </div>

    <div class="form-item">
     <label for="age">年齢</label>
     <input type="number" id="age" name="age" required>
    </div>

    <div class="form-item">
     <label for="gender">性別</label>
      <select id="gender" name="gender">
       <option value="男性">男性</option>
       <option value="女性">女性</option>
       <option value="その他">その他</option>
      </select>
    </div>

    <div class="form-item">
     <label for="phone">電話番号</1abel>
     <input type="tel" id="phone" name="phone" required>
    </div>
   
    <div class="form-item">
     <label for="emai1">メールアドレス：</label>
     <input type="email" id="email" name="email" required>
    </div>

    <div class="form-item">
     <label for="address">住所：</label>
     <input type="text" id="address" name="address" required>
    </div>

    <button type="submit" class="submit-btn">送信</button>
    </form>
    </div>
</body>
</html>