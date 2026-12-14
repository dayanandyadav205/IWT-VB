<?php
$resultMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $marks = $_POST['marks'] ?? [];
    $obtainedMarks = 0;
    $grandTotal = 400;
    $isValid = true;
    $totalSubjects = count($marks);

    for ($i = 0; $i < $totalSubjects; $i++) {
        $mark = $marks[$i];

        // Check if input is numeric and between 0 and 100
        if (!is_numeric($mark) || $mark < 0 || $mark > 100) {
            $resultMessage = "Please enter marks between 0 & 100.";
            $isValid = false;
            break; // Exits the for loop immediately
        }
        $obtainedMarks += (float)$mark;
    }

    if ($isValid && $totalSubjects > 0) {
        $percentage = ($obtainedMarks / $grandTotal) * 100;
        $resultMessage = "Percentage: " . number_format($percentage, 2) . "%";
    }
}
?>

<!DOCTYPE html>
<html>

<body>
    <?php include '../include/header.php'; ?>
    <main>
        <h1>PHP For Loop</h1>
        <form method="POST" action="">
            <input type="text" name="marks[]" placeholder="Subject 1" required><br>
            <input type="text" name="marks[]" placeholder="Subject 2" required><br>
            <input type="text" name="marks[]" placeholder="Subject 3" required><br>
            <input type="text" name="marks[]" placeholder="Subject 4" required><br>
            <button type="submit">Calculate Percentage</button>
        </form>

        <div id="result">
            <?php echo htmlspecialchars($resultMessage); ?>
        </div>
    </main>
    <?php include '../include/footer.php'; ?>

</body>

</html>
