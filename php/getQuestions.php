<?php

require "db.php";

$sql =
    "SELECT * FROM questions";

$result =
    mysqli_query($conn, $sql);

$questions = [];

while($row = mysqli_fetch_assoc($result)){

    $questions[] = [

        "question" =>
            $row["question_text"],

        "type" =>
            $row["question_type"],

        "options" => [

            $row["option_a"],
            $row["option_b"],
            $row["option_c"],
            $row["option_d"]

        ],

        "correct" =>
            $row["correct_answer"]
    ];
}

echo json_encode($questions);

?>