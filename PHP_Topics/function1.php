<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>PHP Functions</h1>
    <h2>To check whether a given no. is odd or even</h2>
    <form action="" method="post">
        <input type="number" name="user_number" placeholder="Enter a number">
        <input type="submit" name="submit">
    </form>

    <?php

    function oddEven(int $number)
    {
        if ($number % 2 == 0) {
            echo "No. is Even";
        }else{
            echo "No. is odd";
        }
    }



    if (isset($_POST['submit'])) {
        $user_number = $_POST['user_number'];

        oddEven($user_number); //function calling
    }
    ?>

</body>

</html>