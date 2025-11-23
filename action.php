<?php
session_start();
require_once("config.inc.php");


$CheckDatabase = new CheckDatabase();

    if (isset($_POST['Login'])) { // falls das Login-Formular abgeschickt wurde...
        $darfrein = $CheckDatabase->login($_POST['username'], $_POST['password']);// eingegebene werte aus dem formular werden an die login funktion übergeben
        if ($darfrein) { // wenn die login aus checkdatabse true zurückgibt dann..
            $_SESSION['name'] = $_POST['username'];

           header("Location:ask.php");
        } else {

            $_SESSION['name'] = "";

            header("Location: index.php?error=1");
        }
        exit;
    }

    // Registrierung
    if (isset($_POST['Register'])) { // wenn register forumlar abgeschickt wurde
       if($_POST['password']){ // und ein  passwort eingegeben wurde
            $CheckDatabase->register($_POST['username'], $_POST['password']); // sind die werte aus dem formular als parameter an die register funktion übergeben
            $_SESSION['name'] = $_POST['username']; // in die session variable : name wird aktueller username gespeichert
           header("Location:ask.php");


        }
        else{
            $_SESSION['name'] = "";
            header("Location: index.php?error=2");
        }

        exit;
    }

    // Logout
    if (isset($_POST['logout'])) {
        session_unset(); // Löscht alle Session-Variablen
        header("Location: index.php");
        exit;
    }






