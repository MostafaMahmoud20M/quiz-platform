<?php

require "../php/db.php";

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

</head>

<body>

    <h1>Admin Dashboard</h1>

    <!-- ===================== -->
    <!-- ADD QUESTION FORM -->
    <!-- ===================== -->

    <form action="addQuestion.php" method="POST">

        <input
            type="text"
            name="question"
            placeholder="Question"
            required
        >

        <br><br>

        <input
            type="text"
            name="option_a"
            placeholder="Option A"
        >

        <br><br>

        <input
            type="text"
            name="option_b"
            placeholder="Option B"
        >

        <br><br>

        <input
            type="text"
            name="correct"
            placeholder="Correct Answer"
            required
        >

        <br><br>

        <select name="type">

            <option value="mcq">
                MCQ
            </option>

            <option value="true_false">
                True / False
            </option>

            <option value="fill_blank">
                Fill Blank
            </option>

        </select>

        <br><br>

        <button type="submit">

            Add Question

        </button>

    </form>

    <hr>

    <!-- ===================== -->
    <!-- QUESTIONS TABLE -->
    <!-- ===================== -->

    <h2>Questions</h2>

    <table border="1" cellpadding="10">

        <tr>

            <th>ID</th>
            <th>Question</th>
            <th>Edit</th>
            <th>Delete</th>

        </tr>

        <?php

        $sql = "SELECT * FROM questions";

        $result = mysqli_query($conn, $sql);

        while($row = mysqli_fetch_assoc($result)){

        ?>

        <tr>

            <td>

                <?php echo $row["id"]; ?>

            </td>

            <td>

                <?php echo $row["question_text"]; ?>

            </td>

            <td>

                <a href="editQuestion.php?id=<?php echo $row['id']; ?>">

                    Edit

                </a>

            </td>

            <td>

                <a href="deleteQuestion.php?id=<?php echo $row['id']; ?>">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</body>
</html>