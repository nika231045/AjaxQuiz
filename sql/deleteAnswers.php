
<?php
session_start();
include 'config.inc.php';

/*if (isset($_GET['show'])) {
    highlight_file(__FILE__);
    exit;
} */


$threadID = ($_POST['threadID']);
$db = new CheckDatabase();


    $stmt = $db->getDB()->prepare("DELETE FROM votes WHERE threadID = :threadID");
    $stmt->bindParam(':threadID', $threadID);
    $stmt->execute();

    echo json_encode(["status" => "success"]);

exit;

