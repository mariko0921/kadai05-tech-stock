<?php
ini_set("display_errors", "1");
error_reporting(E_ALL);

    $title = $_POST["title"];
    $url = $_POST["url"];
    $notice = $_POST["notice"];

    $line = $title . "," . $url . "," . $notice . "\n"; 

    
    $file = fopen("data/data.csv", "a"); 

fwrite($file, $line);
fclose($file);
echo "登録が完了しました！";

?>