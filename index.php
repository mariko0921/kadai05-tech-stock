<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECH STOCK</title>
</head>



<body>
    <form action="write.php" method="POST">
    <label>記事タイトル</label>
    <input type="text" name="title">

    <label>記事URL</label>
    <input type="text" name="url">

    <label>気づき・学び</label>
    <textarea name="notice"></textarea>

    
    <button type="submit">登録</button>

    </form>
    
</body>
</html>