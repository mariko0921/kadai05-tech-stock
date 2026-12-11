<?php
    // エラー表示の設定
    ini_set("display_errors", "1");
    error_reporting(E_ALL);

    // XSS対策の共通関数を読み込む
    require_once 'functions.php';

    // CSVファイルを開く
    $file = fopen("data/data.csv", "r");

    if ($file === false) {
        exit("ファイルを開けませんでした");
    }

    // 読み込んだ記事をためておく配列
    // （新しい順に並べ替えるため、すぐに表示せず一度ためる）
    $articles = [];

    // CSVを1件ずつ読み込む
    while (!feof($file)) {

        /*
        【授業で学んだ方法：fgets()とexplode()】
        1行ずつ読み込み、カンマで分割して配列にする

        $line = fgets($file);

        if ($line === false) {
            break;
        }

        $data = explode(",", $line);
        */


        // 【改善後：fgetcsv()】
        // CSVの読み込みと配列への変換をまとめて行う

        $data = fgetcsv($file, 0, ",", '"', "");

        if ($data === false) {
            break;
        }

        // データが3項目あるか確認する
        if (count($data) !== 3 && count($data) !== 4) {
            continue;
            }

        // 配列の最後に追加する
        $articles[] = $data;
    }
    fclose($file);

    // CSVは古い順に並んでいるので、逆順にして新しい順にする
    $articles = array_reverse($articles);

    // 件数（件数表示・0件の案内に使う）
    $count = count($articles);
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
     <h1>登録記事一覧</h1>

    <?php if ($count === 0) : ?>
        <!-- 0件のときの案内 -->
        <div class="empty">
            <p class="empty__title">まだストックがありません</p>
            <p>気になった記事を見つけたら、最初の1件を登録しよう。</p>
            <a href="index.php" class="btn btn--primary">最初の1件を登録する</a>
        </div>
    <?php else : ?>
        <p class="stock__summary">これまでに <strong><?php echo $count; ?></strong> 件ストック（新しい順）</p>

        <div class="card-list">
        <?php foreach ($articles as $data) : ?>
            <?php
                // URLが http:// か https:// で始まるときだけリンクにする
                // （"javascript:" などをリンクにするとXSSの原因になるため）
                $is_link = preg_match('/\Ahttps?:\/\//i', $data[1]) === 1;
            ?>

            <article class="card">
                <h2 class="card__title">
                    <?php if ($is_link) : ?>
                        <a href="<?php echo h($data[1]); ?>" target="_blank" rel="noopener noreferrer"><?php echo h($data[0] !== "" ? $data[0] : "（タイトルなし）"); ?></a>
                    <?php else : ?>
                        <?php echo h($data[0] !== "" ? $data[0] : "（タイトルなし）"); ?>
                    <?php endif; ?>
                </h2>

                <?php if ($data[1] !== "") : ?>
                    <p class="card__url"><?php echo h($data[1]); ?></p>
                <?php endif; ?>

                <?php if ($data[2] !== "") : ?>
                    <div class="card__notice">
                        <span class="card__label">気づき・学び</span>
                        <p><?php echo nl2br(h($data[2])); ?></p>
                    </div>
                <?php endif; ?>

                <p class="card__date"><?php echo h($data[3] ?? "未記録"); ?></p>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
    </main>

</body>
</html>
