<?php

require "db.php";

// GET JSON DATA
$data =
    json_decode(
        file_get_contents("php://input"),
        true
    );

// SCORE
$score =
    $data["score"];

// SIMPLE USER ID
$user_id = 1;

// SIMPLE CATEGORY ID
$category_id = 1;

// TOTAL QUESTIONS
$total =
    $data["total"];

// INSERT
$sql = "

INSERT INTO quiz_attempts(

    user_id,
    category_id,
    score,
    total_questions

)

VALUES(

    '$user_id',
    '$category_id',
    '$score',
    '$total'

)
";

mysqli_query($conn, $sql);

// RESPONSE
echo json_encode([
    "message" => "Score Saved"
]);

?>