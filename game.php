<?php
// Datenbankverbindung einbinden
include 'config.inc.php';

session_start();

// threadID aus der URL holen, (ask.php schickt die threadID in der URL mit wenn man aufn start button klickt)
$threadID = ($_GET['threadID']);
$db = new CheckDatabase();


//ThreadID in $threads speichern

// holt sich thread namen aus db basierend auf der thread ID, die as der url kommt
$stmt = $db->getDB()->prepare("select name from forum_threads where threadID = :threadID");
$stmt->bindParam(':threadID', $threadID);
$stmt->execute();
$thread = $stmt->fetch(PDO::FETCH_ASSOC);



// Alle Fragen für diesen Thread abrufen und in $questions speichern
$stmt = $db->getDB()->prepare("select questionID, question from forum_questions where threadID = :threadID");
$stmt->bindParam(':threadID', $threadID);
$stmt->execute();
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC); // php data objekt

// prüfen ob im Thread fragen sind oder drauf scheissen???
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Game</title>
    <link rel="stylesheet" href="style/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="header">
    <h1>Kategorie: <?php echo ($thread['name']); ?> </h1> <!-- gibt den namen des threads aus -->
    <a href="ask.php" class="button">Go Back</a>
</div>

<p id="question-text"></p>
<ul id="answer-list"></ul>

<!-- Eingabefeld für Antwort -->
<div class="input-container">
<input type="text" id="answer-input" placeholder="answer here">
<button id="antwortSchicken">Absenden</button>
</div>
<!-- Weiter-Button -->
<button id="naechsteBitte">Weiter</button>


<script>
    // aus php  in js übergeben un in json format wandeln
    let questions = <?php echo json_encode($questions); ?>; // enthält alle fragen aus einem bestimmten thread als array
    let threadID = <?php echo json_encode($threadID); ?>; // enthält die Id des bestimmten threads
</script>
<script src="JS/answers.js"></script>

</body>
</html>
