$(document).ready(function () {
    let currentQuestionIndex = 0; // erste frage hat index 0 & wird angezeigt

    function loadAnswers(questionID) {
        $.ajax({
            url: "answers.php",  // Holt Antworten von answers.php
            type: "GET",
            data: { questionID: questionID },
            dataType: "json",
            success: function (response) {
                let answerList = $("#answer-list").empty(); // weil loadanswera alle zwei 2 neu geladen wird.
                if (response.status === "success") {
                    response.answers.forEach(answer => answerList.append($("<li>").text(answer)));
                } else {
                    answerList.append("<li>no answer yet</li>");
                }
            }
        });
    }

    function submitAnswer() {
        let answerInput = $("#answer-input").val();
        if (!answerInput) return;  // Falls das Feld leer ist, abbrechen
        let questionID = questions[currentQuestionIndex].questionID;

        $.ajax({
            url: "answers.php",
            type: "POST",
            data: { questionID: questionID, answer: answerInput },
            dataType: "json",
            success: function (response) {
                if (response.status === "success") {
                    $("#answer-input").val("");  // Eingabefeld leeren
                    loadAnswers(questionID);  // Antworten erneut laden
                }
            }
        });
    }

    function showNextQuestion() {
        if (currentQuestionIndex < questions.length) { // wenn noch fragen übrig sind...

            $("#question-text").text(questions[currentQuestionIndex].question);//  holt die aktuelle Frage aus dem questions array
            $("#answer-input").val(""); // Eingabefeld leeren
            loadAnswers(questions[currentQuestionIndex].questionID);
        } else {
            $("#question-text").text("Game Over Leidln!");
            $("#answer-input, #antwortSchicken, #naechsteBitte").hide();
            $("#answer-list").empty(); // letzten antwort liste leeren
            //console.log(threadID);
            $.post("deleteAnswers.php", { threadID: threadID });
        }
    }


    setInterval(() => {
        if (currentQuestionIndex < questions.length) {
            loadAnswers(questions[currentQuestionIndex].questionID);
        }
    }, 2000);

    $("#antwortSchicken").click(submitAnswer);
    $("#naechsteBitte").click(() => {
        currentQuestionIndex++;
        showNextQuestion();
    });

    showNextQuestion();
});
