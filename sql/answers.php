<?php
include 'config.inc.php';

session_start();

//header('Content-Type: application/json'); // in url das anhängen: ?show=1 um den code zu sehen
/*if (isset($_GET['show'])) {
    highlight_file(__FILE__);
    exit;
}*/
$db = new CheckDatabase();
$userID = $_SESSION['userID'];

// prüfen ob post anfrage gemacht würde und die daten daraus speichern
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['questionID'], $_POST['answer'])) {
    $questionID = ($_POST['questionID']);
    $answer = ($_POST['answer']);


    // Die `threadID` zur Frage abfragen
    $stmt = $db->getDB()->prepare("select threadID from forum_questions where questionID = :questionID");
    $stmt->bindParam(':questionID', $questionID);
    $stmt->execute();
    $threadID = $stmt->fetchColumn();


    // Antwort in DB speichern (in votes)
    $stmt = $db->getDB()->prepare("insert into  votes (threadID, questionID, answer, userID) 
                                   values (:threadID, :questionID, :answer, :userID)");
    $stmt->bindParam(':threadID', $threadID);
    $stmt->bindParam(':questionID', $questionID);
    $stmt->bindParam(':answer', $answer);
    $stmt->bindParam(':userID', $userID);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "answer" => ($answer)]);
        exit;
    }
}

// Antworten abrufen , wenn get anfrage gemacht wurde
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['questionID'])) {
    $questionID = ($_GET['questionID']);

    $stmt = $db->getDB()->prepare("select answer from  votes where  questionID = :questionID");
    $stmt->bindParam(':questionID', $questionID);
    $stmt->execute();
    $answers = $stmt->fetchAll(PDO::FETCH_COLUMN); // antworten als array speichern in $answers

    echo json_encode(["status" => "success", "answers" => $answers]);
    exit;
}



?>
