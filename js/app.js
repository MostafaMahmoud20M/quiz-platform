fetch("php/getQuestions.php")

.then(res => res.json())

.then(questions => {

    const quiz =
        new QuizEngine(questions);

    quiz.loadQuestion();
});