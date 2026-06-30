<?php
require 'connection.php';

$even = $conn->query("SELECT * FROM tbl_even");
$odd  = $conn->query("SELECT * FROM tbl_odd");

$evenSum = 0;
$oddSum  = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Numbers</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
        }

        .header-title {
            background-color: #1d1f27;
            color: white;
            padding: 12px 20px;
            font-size: 24px;
            font-weight: bold;
            margin: 10px;
        }

        .table-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .number-row {
            border-bottom: 1px solid #ddd;
            padding: 12px 0;
            font-size: 24px;
        }

        .sum-text {
            color: seagreen;
            font-weight: bold;
            margin-top: 20px;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            padding: 5px;
        }

        .reset-btn {
            margin-top: 40px;
            padding: 10px 30px;
            font-size: 28px;
        }
    </style>
</head>

<body>

    <div class="header-title">
        The numbers generated are:
    </div>

    <div class="container mt-5">

        <div class="row">

            <div class="col-md-6">
                <h4 class="table-title">Even Table (tbl-even)</h4>

                <?php while ($row = $even->fetch_assoc()): ?>
                    <div class="row number-row align-items-center text-center">
                        <div class="col-4">
                            <?= $row['number'] ?>
                        </div>

                        <div class="col-4">
                            <a href="edit-number.php?id=<?= $row['id'] ?>&type=even"
                                class="btn btn-outline-secondary action-btn">
                                <i class="fa-solid fa-pencil"></i>
                            </a>

                            <a href="remove-number.php?id=<?= $row['id'] ?>&type=even"
                                class="btn btn-outline-danger action-btn">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>

                    <?php $evenSum += $row['number']; ?>
                <?php endwhile; ?>

                <p class="sum-text">
                    The sum of all EVEN numbers in the tbl-even table is <?= $evenSum ?>.
                </p>
            </div>

            <div class="col-md-6">
                <h4 class="table-title">Odd Table (tbl-odd)</h4>

                <?php while ($row = $odd->fetch_assoc()): ?>
                    <div class="row number-row align-items-center text-center">
                        <div class="col-4">
                            <?= $row['number'] ?>
                        </div>

                        <div class="col-4">
                            <a href="edit-number.php?id=<?= $row['id'] ?>&type=odd"
                                class="btn btn-outline-secondary action-btn">
                                <i class="fa-solid fa-pencil"></i>
                            </a>

                            <a href="remove-number.php?id=<?= $row['id'] ?>&type=odd"
                                class="btn btn-outline-danger action-btn">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>

                    <?php $oddSum += $row['number']; ?>
                <?php endwhile; ?>

                <p class="sum-text">
                    The sum of all ODD numbers in the tbl-odd table is <?= $oddSum ?>.
                </p>
            </div>

        </div>

        <div class="text-center">
            <a href="index.php" class="btn btn-secondary reset-btn">
                Reset
            </a>
        </div>

    </div>

</body>

</html>