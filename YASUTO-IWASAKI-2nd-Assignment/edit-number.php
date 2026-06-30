<?php
require 'connection.php';

$id   = $_GET['id'];
$type = $_GET['type'];

$table = ($type == 'even') ? 'tbl_even' : 'tbl_odd';

$result = $conn->query("SELECT * FROM $table WHERE id = $id");
$data = $result->fetch_assoc();

$error = "";

if (isset($_POST['update'])) {

    $newNum = $_POST['number'];

    if ($newNum < 1 || $newNum > 100) {
        $error = "Number must be between 1 and 100";
    } else {

        $checkEven = $conn->query("SELECT * FROM tbl_even WHERE number = $newNum");
        $checkOdd  = $conn->query("SELECT * FROM tbl_odd WHERE number = $newNum");

        if ($checkEven->num_rows > 0 || $checkOdd->num_rows > 0) {
            $error = "Number already exists";
        } else {

            $conn->query("DELETE FROM $table WHERE id = $id");

            if ($newNum % 2 == 0) {
                $conn->query("INSERT INTO tbl_even (number) VALUES ($newNum)");
            } else {
                $conn->query("INSERT INTO tbl_odd (number) VALUES ($newNum)");
            }

            header("Location: display.php");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Number</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #efefef;
        }

        .card-box {
            margin-top: 60px;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .header {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            padding: 25px;
            border-bottom: 1px solid #ddd;
        }

        .content {
            padding: 40px 60px;
        }

        .question {
            background: #e6e6e6;
            padding: 18px;
            border-radius: 8px;
            font-size: 20px;
            color: #333;
            margin-bottom: 25px;
        }

        input[type="number"] {
            height: 55px;
            font-size: 20px;
            border-radius: 8px;
        }

        .btn-change {
            margin-top: 25px;
            width: 100%;
            height: 55px;
            font-size: 22px;
            color: white;
            border: none;
            border-radius: 8px;
            background: linear-gradient(to right, #5bc0de, #46b8da);
        }

        .btn-cancel {
            margin-top: 15px;
            width: 100%;
            height: 55px;
            font-size: 22px;
            color: white;
            border: none;
            border-radius: 8px;
            background: linear-gradient(to right, #6c757d, #495057);
        }

        .error {
            color: red;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <div class="card card-box shadow-sm">

            <div class="header">
                Enter in the textbox the new number that you want to save to the table
            </div>

            <div class="content">

                <div class="question">
                    Do you want to edit this number <?= $data['number'] ?>?
                </div>

                <form method="post">

                    <input
                        type="number"
                        name="number"
                        class="form-control"
                        placeholder="Type the new number here">

                    <button class="btn-change" name="update">
                        Change
                    </button>

                    <a href="display.php" class="btn btn-cancel">
                        Cancel
                    </a>

                </form>

                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>

            </div>

        </div>

    </div>

</body>

</html>