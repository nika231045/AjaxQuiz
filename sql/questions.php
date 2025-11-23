<?php
include 'config.inc.php';
session_start();

$db = new CheckDatabase();
$userID = $_SESSION['userID'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['question'], $_POST['threadID'])) {

    //
    $question = ($_POST['question']);
    $threadID = ($_POST['threadID']);

    // fragen in tabelle einspeichern
    $stmt = $db->getDB()->prepare("INSERT INTO forum_questions (threadID, userID, question) VALUES (:threadID, :userID, :question)");
    $stmt->bindParam(':threadID', $threadID);
    $stmt->bindParam(':userID', $userID);
    $stmt->bindParam(':question', $question);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "question" => ($question)]);
        exit;
    }
}

// alle fargen aus der db auus einem bestimmten thread holen
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['threadID'])) {
    $threadID = ($_GET['threadID']);

    $stmt = $db->getDB()->prepare("SELECT question FROM forum_questions WHERE threadID = :threadID ORDER BY questionID ASC");
    $stmt->bindParam(':threadID', $threadID);
    $stmt->execute();
    $questions = $stmt->fetchAll(PDO::FETCH_COLUMN);// nur die question spalte pls, thnqqquu


    //encode mach ausm php array ein json objekt, also alle fragen werden in ein json objekt umgewandelt
    // ask.js nimmt das json und
    echo json_encode(["status" => "success", "questions" => $questions]);
    exit;
}


?>
