<?php
function calculate($number1, $number2, $operation)
{
    if (!is_numeric($number1) || !is_numeric($number2)) {
        return "Please enter valid number";
    }
    switch ($operation) {
        case "+":
            return $number1 + $number2;
        case "-":
            return $number1 - $number2;
        case "*":
            return $number1 * $number2;
        case "/":
            return ($number2 != 0) ? $number1 / $number2 : "Error: cannot divide by zero";
        case "**":
            return pow($number1, $number2);
        case "%":
            return $number1 % $number2;
        case "average":
            return ($number1 + $number2) / 2;
        default:
            return "Invalid operation.";
    }
}
