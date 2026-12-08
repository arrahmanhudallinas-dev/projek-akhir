
document.addEventListener("DOMContentLoaded", function () {

    // =====================================
    // 1. DATA PERTANYAAN
    // =====================================

    const questions = [
        {
            left: "/images/kuis/soal1a.avif",
            right: "/images/kuis/soal1b.png",
            correct: "right",
            explanation:
                "Gambar B merupakan gambar AI. Perhatikan bahwa gambar ini memiliki suasana dan pencahayaan yang berbeda dari foto asli."
        },
        {
            left: "/images/kuis/soal2a.jpg",
            right: "/images/kuis/soal2b.jpg",
            correct: "right",
            explanation:
                "Gambar B merupakan gambar AI. Perhatikan detail dan karakteristik gambar kucing tersebut."
        },
        {
            left: "/images/kuis/soal3a.jpg",
            right: "/images/kuis/soal3b.jpg",
            correct: "right",
            explanation:
                "Gambar B merupakan gambar AI. Perhatikan detail bunga dan teksturnya. Tampilan visual saja tidak selalu cukup untuk memastikan asal sebuah gambar."
        }
    ];


    // =====================================
    // 2. MENGAMBIL ELEMEN HTML
    // =====================================

    const imageLeft = document.getElementById("image-left");
    const imageRight = document.getElementById("image-right");

    const quizItems = document.querySelectorAll(".quiz-item");

    const quizCounter = document.getElementById("quiz-counter");

    const feedback = document.getElementById("quiz-feedback");
    const feedbackTitle = document.getElementById("feedback-title");
    const feedbackDescription =
        document.getElementById("feedback-description");

    const nextButton = document.getElementById("next-question");

    const quizContent = document.querySelector(".quiz-content");

    const quizResult = document.getElementById("quiz-result");
    const finalScore = document.getElementById("final-score");

    const restartButton = document.getElementById("restart-quiz");


    // =====================================
    // 3. PENGECEKAN ELEMEN
    // =====================================

    if (
        !imageLeft ||
        !imageRight ||
        !quizCounter ||
        !feedback ||
        !feedbackTitle ||
        !feedbackDescription ||
        !nextButton ||
        !quizContent ||
        !quizResult ||
        !finalScore ||
        !restartButton ||
        quizItems.length !== 2
    ) {
        console.error("Elemen HTML kuis tidak ditemukan!");
        return;
    }

    console.log("CekDulu Quiz berhasil dijalankan!");


    // =====================================
    // 4. VARIABEL KUIS
    // =====================================

    let currentQuestion = 0;
    let score = 0;
    let answered = false;


    // =====================================
    // 5. MENAMPILKAN SOAL
    // =====================================

    function showQuestion() {

        const question = questions[currentQuestion];

        imageLeft.src = question.left;
        imageRight.src = question.right;

        quizCounter.textContent =
            `Latihan ${currentQuestion + 1} dari 3`;

        quizContent.hidden = false;
        feedback.hidden = true;
        quizResult.hidden = true;

        quizItems.forEach(item => {

            const button = item.querySelector(".quiz-answer");

            button.disabled = false;

            button.classList.remove("correct", "incorrect");

        });

        nextButton.textContent =
            currentQuestion === 2
                ? "Lihat Hasil"
                : "Soal Berikutnya";

        answered = false;
    }


    // =====================================
    // 6. MEMERIKSA JAWABAN
    // =====================================

    function checkAnswer(selectedAnswer) {

        if (answered) return;

        answered = true;

        const question = questions[currentQuestion];

        const isCorrect =
            selectedAnswer === question.correct;

        if (isCorrect) {
            score++;
            feedbackTitle.textContent = "Jawaban Kamu Benar!";
        } else {
            feedbackTitle.textContent = "Jawaban Belum Tepat!";
        }

        feedbackDescription.textContent =
            question.explanation;

        // Memberikan tanda pada jawaban
        quizItems.forEach(item => {

            const button = item.querySelector(".quiz-answer");

            button.disabled = true;

            if (button.dataset.answer === question.correct) {

                button.classList.add("correct");

            } else if (
                button.dataset.answer === selectedAnswer
            ) {

                button.classList.add("incorrect");

            }

        });

        feedback.hidden = false;

        console.log(
            `Soal ${currentQuestion + 1}:`,
            isCorrect ? "Benar" : "Salah"
        );
    }


    // =====================================
    // 7. KLIK GAMBAR ATAU TOMBOL
    // =====================================

    quizItems.forEach(item => {

        item.style.cursor = "pointer";

        item.addEventListener("click", function () {

            const button = item.querySelector(".quiz-answer");

            if (button.disabled || answered) return;

            const selectedAnswer = button.dataset.answer;

            checkAnswer(selectedAnswer);

        });

    });


    // =====================================
    // 8. TOMBOL BERIKUTNYA
    // =====================================

    nextButton.addEventListener("click", function () {

        if (!answered) return;

        if (currentQuestion < questions.length - 1) {

            currentQuestion++;

            showQuestion();

        } else {

            showResult();

        }

    });


    // =====================================
    // 9. HASIL AKHIR
    // =====================================

    function showResult() {

        quizContent.hidden = true;
        feedback.hidden = true;

        quizResult.hidden = false;

        quizCounter.textContent = "Tes Selesai!";

        finalScore.textContent =
            `Kamu berhasil menjawab ${score} dari 3 soal dengan benar.`;

    }


    // =====================================
    // 10. ULANGI TES
    // =====================================

    restartButton.addEventListener("click", function () {

        currentQuestion = 0;
        score = 0;
        answered = false;

        showQuestion();

    });


    // =====================================
    // 11. MULAI KUIS
    // =====================================

    showQuestion();

});
