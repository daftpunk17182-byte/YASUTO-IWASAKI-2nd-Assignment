<?php
require 'connection.php';

$conn->query("TRUNCATE tbl_even");
$conn->query("TRUNCATE tbl_odd");

if (isset($_POST['generate'])) {

    $count = 0;

    while ($count < 10) {
        $num = rand(1, 100);

        if ($num % 2 == 0) {
            $sql = "INSERT IGNORE INTO tbl_even (number) VALUES ($num)";
        } else {
            $sql = "INSERT IGNORE INTO tbl_odd (number) VALUES ($num)";
        }

        if ($conn->query($sql)) {
            $count++;
        }
    }

    header("Location: display.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Numbers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
        }

        .main-card {
            margin-top: 80px;
            border-radius: 8px;
        }

        .top-section {
            padding: 40px 20px;
        }

        .main-title {
            font-size: 32px;
            font-weight: bold;
            text-align: center;
        }

        .sub-text {
            color: #2e8b57;
            font-size: 20px;
            text-align: center;
            margin-top: 20px;
        }

        .bottom-section {
            background-color: #e9ecef;
            padding: 30px;
            text-align: center;
        }

        .generate-btn {
            width: 300px;
            font-size: 22px;
            padding: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card main-card shadow">

            <div class="top-section">
                <p class="main-title">
                    Click the button to generate 10 random numbers from 1-100.
                </p>

                <p class="sub-text">
                    The even numbers generated will be saved to the table named <b>tbl-even</b>.
                    The odd numbers generated will be saved to table named <b>tbl-odd</b>.
                </p>
            </div>

            <div class="bottom-section">
                <form method="post">
                    <button name="generate" class="btn btn-primary generate-btn">
                        Click Me!
                    </button>
                </form>
            </div>

        </div>

    </div>

</body>

</html>