<?php

require "../php/db.php";

// GET DATA
$id = $_POST["id"];

$question = $_POST["question"];

$correct = $_POST["correct"];

// UPDATE QUERY
$sql = "

UPDATE questions

SET

question_text = '$question',

correct_answer = '$correct'

WHERE id = $id

";

// RUN QUERY
mysqli_query($conn, $sql);

// RETURN TO DASHBOARD
header("Location: dashboard.php");

?>