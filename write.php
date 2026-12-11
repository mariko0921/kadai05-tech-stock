<?php
    // 完了画面でタイトルを表示するため、XSS対策の共通関数を読み込む
    require_once 'functions.php';
?>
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
    <section class="done">
    <div class="done__icon">✓</div>
    <h1 class="done__title">
<?php
ini_set("display_errors", "1");
error_reporting(E_ALL);

    $title = $_POST["title"];
    $url = $_POST["url"];
    $notice = $_POST["notice"];
    date_default_timezone_set("Asia/Tokyo");
    $created_at = date("Y-m-d H:i:s");
    
  /*
    【授業で学んだ方法：fwrite()】
    文字列を作成してCSVに書き込む

    $line = $title . "," . $url . "," . $notice . "\n";

    $file = fopen("data/data.csv", "a");
    fwrite($file, $line);
    fclose($file);
    */


    // 【改善後：fputcsv()】
    // カンマや改行を含むデータにも対応する方法


    $file = fopen("data/data.csv", "a"); 

    fputcsv($file, [$title, $url, $notice, $created_at], ",", '"', "");
    fclose($file);
    echo "登録が完了しました！";

?>
    </h1>
    <p class="done__text">「<?php echo h($title); ?>」をストックしました。</p>

    <div class="done__actions">
        <a href="index.php" class="btn btn--primary">続けて登録する</a>
        <a href="read.php" class="btn btn--secondary">一覧を見る</a>
    </div>
    </section>
    </main>
</body>
</html>
