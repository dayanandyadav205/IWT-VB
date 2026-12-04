<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JavaScript Variables</title>
    <style>
        main{
            font-size: 30px;
        }
    </style>
</head>

<body>
    <?php include '../include/header.php'; ?>

    <main>
        <h1>JS Variables</h1>

        <script>
        const x = 1;

            {
                document.writeln(x + 1);
            }

        x = 2;

            {
                document.writeln(x + 1);
            }

            x = 3;

            {
                document.writeln(x + 1);
            }
        </script>

        <!-- <script>
            {
                document.writeln("The value of x: ", x + 2);
            }
            {
                 document.writeln(x+1);
            }
        </script> -->
    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>