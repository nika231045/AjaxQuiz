// fragen aus db ladne und anzeigen lassen:

$(document).ready(function() {
    function loadQuestions(threadID) { // parameter ThreadID enthält die ID des threads aus dem die fragen geholt werden sollen
        $.ajax({
            url: "questions.php",
            type: "GET",
            data: { threadID: threadID }, // loadQuestion bekommt die gesuchte ThreadID und holt sihc dann die fragen dazu
            dataType: "json",
            success: function(response) { // wenn die anfrage mitm thread erfolgreich war, kommt ein response(json mit der frage)
                if (response.status === "success") {
                    let questionList = $("#thread-" + threadID + " .question-list"); // alle fragen aus dem einen thread
                    questionList.empty(); // Alte Fragen entfernen damit nicht die gleichen Fragen mehrmals angezeigt werden

                    response.questions.forEach(function(question) { // alle aktuellen fragen die es in dem thread gibt, werden durchgegangen und in die liste eingefügt
                        questionList.append("<li>" + question + "</li>");
                    });
                }
            }
        });
    }


    // fragen an questions.php schicken
    $(".question-form").submit(function(event) { // das fourmular wird abgefangen nachdem es abgeschickt/submitted wird
        event.preventDefault(); // Verhindert Neuladen der Seite

        let form = $(this); // verweis auf das formular in speichern in eine variable, dann kann ich mit find() die richtigen inputs finden


        //sucht im gennanten fourmular nach einem input mit dem atrribut threadID un holt sich den value (also die threadID) davon
        let threadID = form.find("input[name='threadID']").val(); // remember das ist hidden


        let questionText = form.find("input[name='question']").val();

        $.ajax({ // = jquery methode , um anfrage an server zu senden, dh js schick daten an server ohne die seite neu zu laden
            url: "questions.php", // anfrage hier hinshcicken ,(von dort wird sie in db gespeichert)
            type: "POST",
            data: { threadID: threadID, question: questionText }, // werte die geschickt werden
            dataType: "json", // erwartete antwort ist json

            //success ist eine vordefinierte funktion von ajax, die automatisch aufgerufen wird, wenn die anfrage erfolgreich war--> its a callback function bro

            success: function(response) { //response enthält daten die vom server zurück geschickt wurden(also die erstellten fragen mit threadID)
                if (response.status === "success") { // wenn stmt erfolgreich war, also neue frage erfolgreich gespeichert wurde,
                    // Neue Frage in die Liste einfügen

                                         //findet das div   mit der id xy  und nimmt daraus  liste der fragen
                    let questionList = $("#thread-" + threadID + " .question-list"); // ich hab ja mehrere threads, deshalb muss ich die threadID mitgeben


                    // questionlist enthält die neu erstellte frage und diese wird nun mit append automatisch anhegähgt in die liste
                    questionList.append("<li>" + response.question + "</li>");

                    // Eingabefeld leeren damit man den etxt nicht imme rlöschen muss
                    form.find("input[name='question']").val("");
                loadQuestions(threadID); // Fragen nachladen
                     }
            }

        });

    });


    // Thread aufklappen & Fragen laden
    $(".toggle-thread").click(function() {
        let threadID = $(this).data("threadid");
        let threadBox = $("#thread-" + threadID);

        if (threadBox.is(":visible")) {
            threadBox.hide();
        } else {
            threadBox.show();
            loadQuestions(threadID);
        }
    });

    // Fragen automatisch nachladen
    setInterval(function() {
        $(".question-list").each(function() {
            let threadID = $(this).closest("div").attr("id").replace("thread-", ""); // von GPT
            loadQuestions(threadID);
        });
    }, 2000);

});
