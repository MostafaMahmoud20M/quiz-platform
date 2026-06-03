<?php

require "../php/db.php";

// GET ID
$id = $_GET["id"];

// GET QUESTION
$sql =
    "SELECT * FROM questions WHERE id = $id";

$result =
    mysqli_query($conn, $sql);

$row =
    mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Question</title>

</head>

<body>

    <h1>Edit Question</h1>

    <form action="updateQuestion.php" method="POST">

        <input
            type="hidden"
            name="id"
            value="<?php echo $row['id']; ?>"
        >

        <input
            type="text"
            name="question"
            value="<?php echo $row['question_text']; ?>"
        >

        <br><br>

        <input
            type="text"
            name="correct"
            value="<?php echo $row['correct_answer']; ?>"
        >

        <br><br>

        <button type="submit">

            Update

        </button>

    </form>

</body>
</html>