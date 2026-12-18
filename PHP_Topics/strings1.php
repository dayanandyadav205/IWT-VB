<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Strings</h1>
    <?php
    $str1 = "Dayanand";
    $str2 = "Yadav";

    // echo '$str1';
    echo "$str1";
    ?>

    <h2>"String" length</h2>
    <?php


    echo strlen("$str1");
    ?>


    <h2>Word Count</h2>
    <?php


    echo str_word_count("$str1");
    echo "<br/>";
    echo str_word_count("Amit kumar");
    ?>

    <h2>uppercase</h2>
    <?php
    echo strtoupper("$str1");
    
    ?>

     <h2>lowercase</h2>
    <?php
    echo strtolower("$str1");
    
    ?>

    <h2>Concate</h2>
    <?php
    echo $str1." ".$str2;
    ?>

</body>

</html>