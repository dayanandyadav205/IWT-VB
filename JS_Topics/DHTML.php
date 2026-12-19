<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .dark-theme {
            background-color: black;
            color: white;
        }
    </style>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <h1>DHTML</h1>
    <button onclick="toggleTheme()">Dark Theme</button>
    <script>
        function toggleTheme() {
            document.body.classList.toggle("dark-theme");
        }
    </script>

</body>

</html>