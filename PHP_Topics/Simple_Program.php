<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Simple Program</title>
</head>

<body>


    <h1>PHP Simple Program 1</h1> <br>

    <?php
    echo "Hello PHP";

    ?>



    <h1>PHP Simple Program 2</h1>
    <form action="" method="POST">
        <input type="text" name="fname" placeholder="first name">
        <input type="number" name="percentage" placeholder="percentage">
        <br>
        <input type="submit" name="submit">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $fname =  $_POST['fname'];
        $percentage = $_POST['percentage'];

        echo "Hello " . $fname . "<br/>";

        if ($percentage > 60) {
            echo "You are passed with first division";
        }
    }
    ?>

</body>

</html>