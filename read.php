<?php
    $file = fopen("data/data.csv", "r");

    while (!feof($file)) {
        $line = fgets($file);
        echo $line;
    }

    fclose($file);
?>