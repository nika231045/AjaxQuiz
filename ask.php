<?php
include 'config.inc.php';

session_start();
if (!isset($_SESSION['userID'])) { // wenn die session variable userID nicht gesetzt ist...
    header("Location: index.php");
    exit;
}

$db = new CheckDatabase(); //damit ich auf die funktionen zugreifen kann

$userID = $_SESSION['userID']; // ID des aktuell eingeloggten users

// Neuen Thread speichern über createThread()
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['threadName'])) { // wenn server eine post anfrage bekommt und threadName geschickt wird
    $threadName = ($_POST['threadName']);

    // userID kommt aus der session und threadName aus dem post request, beides wird an die funktion übergeben
    if ($db->createThread($threadName, $userID)) { // ruft funktion auf und gibt gleichzeitig rüclgabewert true/false zurück, wenn true dann...
        header("Location: ask.php");
        exit;
    }
}

// Alle Threads abrufen
$stmt = $db->getDB()->query("SELECT * FROM forum_threads");
$threads = $stmt->fetchAll(PDO::FETCH_ASSOC); // $threads enthält nun alle threads aus der db , es ist ien assotiativ array

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style/ask.css">
    <title>ask</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="JS/ask.js"></script>
</head>
<body class="ask-page">
<h2>Add a new category</h2>
<form action="action.php" method="POST">
    <button type="submit" name="logout" class="logout-button">Logout</button>
</form>

<form method="post">
    <input type="text" name="threadName" placeholder="name a category" required>
    <button type="submit">post</button>
</form>

<h2>or choose one</h2>
<ul>

    <!-- schleife erstellt für jedes thread ein li element-->
    <?php foreach ($threads as $thread): ?> <!--  durchläuft jedes einzelene element(aslo thread) aus dem array -->
        <li>
            <button class="toggle-thread" data-threadid="<?php echo $thread['threadID']; ?>"> <!-- data-threadid = ein attribut, es speichert die ID in den button damit js das später nutzen kann -->
                <?php echo ($thread['name']); ?>  <!-- gibt den namen des thread im button aus  -->
            </button>

            <a href="game.php?threadID=<?php echo $thread['threadID']; ?>"> <!-- url wichtig fürs game  -->
                <button class="start">link to game</button>
            </a>
            <div id="thread-<?php echo $thread['threadID']; ?>" style="display:none;">
                <form class="question-form">
                    <input type="hidden" name="threadID" value="<?php echo $thread['threadID']; ?>"> <!-- hidden input field speichert die
                                                                                                        threadID damit ich sie an per post request schicken kann -->
                    <input type="text" name="question" placeholder="ask a question(pls dont be boring, thx :*" required>

                    <button type="submit">add</button>
                </form>

                <!-- Alle Fragen zu diesem Thread  anzeigen -->
                <ul class="question-list"></ul>

            </div>
        </li>
    <?php endforeach; ?>
</ul>

</body>
