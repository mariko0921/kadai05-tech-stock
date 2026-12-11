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
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>TECH STOCK</title>
</head>
<body>

     <h1>登録記事一覧</h1>

    <table border="1">
        <tr>
        <th>記事タイトル</th>
        <th>記事URL</th>
        <th>気づき・学び</th>
        <th>登録日時</th>
        </tr>

        <?php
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
        ?>

        <tr>
            <td><?php echo h($data[0]); ?></td>
            <td><?php echo h($data[1]); ?></td>
            <td><?php echo h($data[2]); ?></td>
            <td><?php echo h($data[3] ?? "未記録"); ?></td>
        </tr>

        <?php
            }
            fclose($file);
        ?>

    </table>

</body>
</html>