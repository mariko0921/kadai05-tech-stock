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