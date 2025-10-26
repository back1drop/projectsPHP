
<?php
session_start();
include('functions.php');
if (isset($_POST["calculate"])) {
    $number1 = $_POST['number1'];
    $number2 = $_POST['number2'];
    $operation = $_POST['operations'] ?? null;
    $result = calculate($number1, $number2, $operation);
    if (!isset($_SESSION['history'])) {
        $_SESSION['history'] = [];
    }
    $_SESSION['history'][] = "{$number1} {$operation} {$number2} = {$result}";
    if (count($_SESSION['history']) > 5) {
        array_shift($_SESSION['history']);
    }

    echo "<h2>Result: </h2>";
    echo "<p><strong>$result</strong></p>";

    echo "<h3>History (last 5):</h3>";
    foreach (array_reverse($_SESSION['history']) as $entry) {
        echo "<p>$entry</p>";
    }

    echo '<a href="index.php">Go back</a>';
}
?>