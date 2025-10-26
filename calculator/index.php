<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        form {
            background: #fff;
            padding: 20px 40px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 350px;
        }

        input[type=text] {
            width: 100%;
            margin-bottom: 10px;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        input[type=radio] {
            margin-right: 5px;
        }

        input[type=submit] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
        }

        input[type=submit]:hover {
            background: #0056b3;
        }

        h1 {
            color: #333;
        }
    </style>
    <script>
        function validateForm() {
            let n1 = document.forms["calcForm"]["number1"].value;
            let n2 = document.forms["calcForm"]["number2"].value;
            if (n1 === "" || n2 === "") {
                alert("Please enter both numbers!");
                return false;
            }
            if (isNaN(n1) || isNaN(n2)) {
                alert("Please enter valid numeric values!");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
    <form name="calcForm" action="calculator.php" method="post" onsubmit="return validateForm()">
        <label>Number1: </label>
        <input type="text" name="number1" value="<?php echo isset($_POST['number1']) ? htmlspecialchars($_POST['number1']) : ''; ?>">
        <label>Number2: </label>
        <input type="text" name="number2" value="<?php echo isset($_POST['number2']) ? htmlspecialchars($_POST['number2']) : ''; ?>"><br>
        <label>Operations</label><br>
        <input type="radio" name="operations" value="+"> Addition
        <input type="radio" name="operations" value="-"> Subtraction
        <input type="radio" name="operations" value="*"> Multiplication <br>
        <input type="radio" name="operations" value="/"> Division
        <input type="radio" name="operations" value="**"> Power
        <input type="radio" name="operations" value="%"> Modulus
        <input type="radio" name="operations" value="average"> Average
        <br><br>
        <input type="submit" name="calculate" value="calculate">
    </form>

</body>

</html>