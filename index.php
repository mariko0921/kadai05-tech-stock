<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TECH STOCK</title>
    <link rel="stylesheet" href="css/style.css">
</head>



<body>
    <?php include 'parts/header.php'; ?>

    <main>
    <div class="page-head">
        <h1>テック情報をストック</h1>
        <p class="page-head__lead">気になった記事と、そこから得た気づきを残しておこう。</p>
    </div>

    <form action="write.php" method="POST" class="form-card">
    <div class="field">
        <label for="title">記事タイトル <span class="badge-required">必須</span></label>
        <input type="text" name="title" id="title" placeholder="例：個人のタスク管理こそ『Linear』" required autofocus>
    </div>

    <div class="field">
        <label for="url">記事URL</label>
        <input type="url" name="url" id="url" placeholder="https://example.com/article">
    </div>

    <div class="field">
        <label for="notice">気づき・学び</label>
        <textarea name="notice" id="notice" rows="6" placeholder="例：1週間区切りで振り返ると、タスクが溜まりにくい。自分の学習記録にも使えそう。"></textarea>
        <p class="field__hint">あとで読み返したときの自分に向けて、一言でもOK。</p>
    </div>


    <button type="submit">ストックする</button>

    </form>
    </main>

</body>
</html>
