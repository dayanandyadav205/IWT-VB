<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
    <h1>DOM Manipulation</h1>

    <img src="" alt="" id="myImg">

    <p id="mypara">Hello HTML</p>

    <button onclick="manipulateText()">Add element</button>

    <button onclick="removeElement()">Remove element</button>

    <script>
        function manipulateText() {
            document.getElementById('mypara').innerText = "Hello JavaScript";
            document.getElementById('mypara').style.color = "red";
            document.getElementById('mypara').style.fontSize = "50px";
            document.getElementById('myImg').src = "/images/iwt5.jpg";
        }

        function removeElement(){
            document.getElementById('mypara').innerText = "";
            document.getElementById('mypara').style.color = "";
            document.getElementById('mypara').style.fontSize = "";
            document.getElementById('myImg').src = "";
        }
    </script>

    <?php include '../include/footer.php'; ?>


    
</body>

</html>


