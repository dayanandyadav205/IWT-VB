<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JS-conditions</title>
</head>

<body>
    <main>
        <h1>JS-conditions</h1>
        <h2>If Condition</h2>

        <div class="quizContainer">
            <h4>Q.1 What is 7+2?</h4>
            <ul style="list-style-type: none;">
                <li><input type="radio" name="q1" id="">a. 5</li>
                <li><input type="radio" name="q1" id="">b. 11</li>
                <li><input type="radio" name="q1" id="correctAnsQ1">c. 9</li>
                <li><input type="radio" name="q1" id="">d. 10</li>
            </ul>

            <h4>Q.2 What is 7-2?</h4>
            <ul style="list-style-type: none;">
                <li><input type="radio" name="q2" id="correctAnsQ2">a. 5</li>
                <li><input type="radio" name="q2" id="">b. 11</li>
                <li><input type="radio" name="q2" id="">c. 9</li>
                <li><input type="radio" name="q2" id="">d. 10</li>
            </ul>

            <h4>Q.3 What is 7*2?</h4>
            <ul style="list-style-type: none;">
                <li><input type="radio" name="q3" id="">a. 5</li>
                <li><input type="radio" name="q3" id="correctAnsQ3">b. 14</li>
                <li><input type="radio" name="q3" id="">c. 9</li>
                <li><input type="radio" name="q3" id="">d. 10</li>
            </ul>


            <h4>Q.4 What is 7/2?</h4>
            <ul style="list-style-type: none;">
                <li><input type="radio" name="q4" id="">a. 7.5</li>
                <li><input type="radio" name="q4" id="">b. 1.4</li>
                <li><input type="radio" name="q4" id="">c. 3.9</li>
                <li><input type="radio" name="q4" id="correctAnsQ4">d. 3.5</li>
            </ul>

            <p id="displayScore">Score: </p>
            <p id="dispWrongAnswers">Wrong Answers: </p>
            <p id="displayPercentage">Percentage: </p>
            <button onclick="getScore()">Get Your Score</button>

        </div>
    </main>

    <script>
        function getScore() {
            let score = 0;
            let percentage = 0;
            let wrongAnswer = 0;

            // for Question 1
            if(document.querySelector('input[name="q1"]:checked')) {
                if (document.getElementById('correctAnsQ1').checked) {
                    score++;
                } else {
                    wrongAnswer++;
                }
            }

            // for Question 2
            if (document.getElementById('correctAnsQ2').checked) {
                score++;
            }else {
                wrongAnswer++;
            }

            // for Question 3
            if (document.getElementById('correctAnsQ3').checked) {
                score++;
            }else {
                wrongAnswer++;
            }

            // for Question 4
            if (document.getElementById('correctAnsQ4').checked) {
                score++;
            }else {
                wrongAnswer++;
            }

            document.getElementById('displayScore').innerHTML = "Your Score: " + score;

             document.getElementById('dispWrongAnswers').innerHTML = "Your Wrong Answers: " + wrongAnswer;
            
            
            percentage = score / 4 * 100;
            document.getElementById('displayPercentage').innerHTML = "Your percentage: " + percentage + "%";
        }
    </script>
</body>

</html>