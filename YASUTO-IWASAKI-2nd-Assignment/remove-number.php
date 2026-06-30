<?php
require 'connection.php';

$id   = $_GET['id'];
$type = $_GET['type'];

$table = ($type == 'even') ? 'tbl_even' : 'tbl_odd';

$conn->query("DELETE FROM $table WHERE id = $id");

header("Location: display.php");
