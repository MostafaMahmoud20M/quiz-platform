class QuizEngine {

    constructor(questions) {

        this.questions = questions;
        this.currentIndex = 0;
        this.score = 0;
    }

    // =========================
    // LOAD QUESTION
    // =========================

    loadQuestion() {

        const questionBox =
            document.querySelector("#quiz-form");

        const q =
            this.questions[this.currentIndex];

        let html = `
        
        <fieldset class="question-block">

            <legend>
                Question ${this.currentIndex + 1}
            </legend>

            <p>${q.question}</p>
        `;

        // MCQ + TRUE FALSE
        if (
            q.type === "mcq" ||
            q.type === "true_false"
        ) {

            html += `<div class="answers-grid">`;

            q.options.forEach(option => {

                html += `
                
                <label>

                    <input 
                        type="radio"
                        name="answer"
                        value="${option}"
                    >

                    ${option}

                </label>
                `;
            });

            html += `</div>`;
        }

        // FILL BLANK
        else if (q.type === "fill_blank") {

            html += `
            
            <input
                type="text"
                id="fill-answer"
                placeholder="Enter answer"
            >
            `;
        }

        html += `
        
        </fieldset>

        <div class="quiz-buttons">

            <button 
                type="button"
                id="next-btn"
            >
                Next
            </button>

        </div>
        `;

        questionBox.innerHTML = html;

        // BUTTON EVENT
        document
            .querySelector("#next-btn")
            .addEventListener(
                "click",
                () => this.nextQuestion()
            );

        // UPDATE QUESTION NUMBER
        document.querySelector(
            "#current-question"
        ).textContent =
            this.currentIndex + 1;
    }

    // =========================
    // CHECK ANSWER
    // =========================

    checkAnswer() {

        const q =
            this.questions[this.currentIndex];

        let answer = "";

        // RADIO
        if (
            q.type === "mcq" ||
            q.type === "true_false"
        ) {

            const selected =
                document.querySelector(
                    'input[name="answer"]:checked'
                );

            if (selected) {

                answer = selected.value;
            }
        }

        // TEXT INPUT
        else if (q.type === "fill_blank") {

            answer =
                document.querySelector(
                    "#fill-answer"
                ).value;
        }

        // SCORE
        if (
            answer.toLowerCase() ===
            q.correct.toLowerCase()
        ) {

            this.score++;
        }

        // UPDATE SCORE
        document.querySelector(
            "#score"
        ).textContent =
            this.score;
    }

    // =========================
    // NEXT QUESTION
    // =========================

    nextQuestion() {

        this.checkAnswer();

        this.currentIndex++;

        // STILL QUESTIONS
        if (
            this.currentIndex <
            this.questions.length
        ) {

            this.loadQuestion();

            this.updateProgress();
        }

        // QUIZ FINISHED
      else {

    // SEND SCORE
    fetch(
        "php/submitScore.php",
        {
            method: "POST",

            headers: {
                "Content-Type":
                    "application/json"
            },

            body: JSON.stringify({

                score: this.score,

                total:
                    this.questions.length
            })
        }
    )

    .then(res => res.json())

    .then(data => {

        alert(
            `Quiz Finished\nScore: ${this.score}`
        );

        console.log(data);
    });

}
        }
    }

    // =========================
    // PROGRESS BAR
    // =========================

    updateProgress() {

        const progress =
            (
                this.currentIndex /
                this.questions.length
            ) * 100;

        document.querySelector(
            "#quiz-progress"
        ).value = progress;
    }

}