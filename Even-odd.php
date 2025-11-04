<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #E3F2FD;
            font-family: Arial, Helvetica, sans-serif;
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;

        }

        .card {
            background: #fff;
            width: 360px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 6px 18px rgba(0, 0, 00.15);
            animation: fadeIn 0.6s ease-out;
        }

        form {
            width: 100%;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card h2 {
            color: #0D47A1;
            text-align: center;
            margin-bottom: 25px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #90CAF9;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 16px;
        }

        input[type="submit"] {
            width: 100%;

            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            color: white;
            cursor: pointer;
            transition: 0.3s ease;
        }

        input[type="submit"] {
            background: #1976D2;
        }

        input[type="submit"]:hover {
            background: #0D47A1;
        }



        .result {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }

        .even {
            background: #C8E6C9;
            color: #1B5E20;
        }

        .odd {
            background: #FFCDD2;
            color: #B71C1C;
        }

        .error {
            background: #FFEE58;
            color: #6A4F00;
        }
    </style>
</head>

<body>
    <div class="card">
        <h2>Even & Odd Number Checker</h2>

        <form action="index.php" method="post">
            <input type="text" name="number" placeholder="Enter a number">
            <input type="submit" name="checker" value="checker">

            <?php

            function check($num)
            {
                $result = $num % 2;
                if ($result == 0) {
                    echo "<p class='result even'>$num is an <strong>Even</strong> number ✅</p>";
                } else {
                    echo "<p class='result odd'>$num is an <strong>Odd</strong> number 🔴</p>";
                }
            }
            if (isset($_POST["checker"])) {
                if (isset($_POST['number'])) {
                    $number = $_POST['number'];
                    if (!is_numeric($number)) {
                        echo "<p class='result error'>⚠ Please enter a valid number</p>";
                    } else {
                        check($number);
                    }
                } else {
                    echo "<p class='result error'>⚠ Input cannot be empty</p>";
                }
            }
            ?>
        </form>
    </div>

</body>

</html>