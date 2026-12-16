<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include './include/header.php'; ?>

    <h1>Welcome <?php echo ($email); ?></h1>

    <a href="logout.php">Logout</a>

    <?php include './include/footer.php'; ?>

</body>

</html>