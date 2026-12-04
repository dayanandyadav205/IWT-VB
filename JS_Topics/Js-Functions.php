<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JS Functions</title>
    <script>
        function changeText() {
            document.getElementById('myPara').innerHTML = "Hello JavaScript";
            document.getElementById('myPara').style.color = "#ff0000";

        }
    </script>
</head>

<body>
    <?php include '../include/header.php';?>
    <main>
        <h1>JS Functions</h1>
        <p id="myPara">This is HTML Content</p>
        <button onclick="changeText()">Click here</button>
    </main>

      <?php include '../include/footer.php';?>
</body>

</html>