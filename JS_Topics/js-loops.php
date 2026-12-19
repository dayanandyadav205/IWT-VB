<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docu</title>
</head>

<body>
    <?php include '../include/header.php'; ?>
<main>
    <h1>JS Loops</h1>
    <h2>for loop</h2>

    <input type="number" class="marks" placeholder="TOC marks out of 100">
    <br><br>
    <input type="number" class="marks" placeholder="DBMS marks out of 100">
    <br><br>
    <input type="number" class="marks" placeholder="CS marks out of 100">
    <br><br>
    <input type="number" class="marks" placeholder="IWT marks out of 100">
    <br>
    <p id="percentage">Your Percentage is: </p>

    <button onclick="calcualatePercentageDoWhile()">Calcualte Percentage</button>

    <script>
        function calculatePercentage() {
            let inputs = document.getElementsByClassName("marks");
            let obtainedMarks = 0;
            const grandTotal = 400;

            for (let i = 0; i < inputs.length; i++) {
                let mark = Number(inputs[i].value);
                obtainedMarks = obtainedMarks + mark;
            }
            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('percentage').innerHTML = "Your Percentage is: " + percentage.toFixed(2) + "%";
        }
    </script>

    <script>
        function calcualatePercentageWhile() {
            let inputs = document.getElementsByClassName('marks');
            let obtainedMarks = 0;
            let grandTotal = 400;
            let i = 0;

            while (i < inputs.length) {
                let mark = Number(inputs[i].value);
                obtainedMarks = obtainedMarks + mark;
                i++;
            }

            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('percentage').innerHTML = "Your Percentage is (Using while loop): " + percentage.toFixed(2) + "%";


        }
    </script>

    <script>
        function calcualatePercentageDoWhile() {
            let inputs = document.getElementsByClassName('marks');
            let obtainedMarks = 0;
            let grandTotal = 400;
            let i = 0;

            do {
                let mark = Number(inputs[i].value);
                obtainedMarks = obtainedMarks + mark;
                i++;
            } while (i < inputs.length);

            let percentage = obtainedMarks / grandTotal * 100;
            document.getElementById('percentage').innerHTML = "Your Percentage is (Using Do while loop): " + percentage.toFixed(2) + "%";


        }
    </script>

    </main>
</body>

</html>

<!-- 80507080/400*100 -->