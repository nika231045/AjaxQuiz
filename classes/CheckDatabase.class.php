<?php

class CheckDatabase
{
    private $db;

    function __construct()
    {
        try {
            $this->db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PW);
        } catch (PDOException $e) {
            echo "Verbindung fehlgeschlagen";
            die();
        }
    }

    function login($user, $password) // parameter aus der action.php
    {
        // userID UND password aus der Datenbank abrufen
        $stmt = $this->db->prepare("SELECT userID, password FROM login WHERE user=:user"); // user ist hier platzhalter und der echte user wird durch bindParam ersetzt
        $stmt->bindParam(":user", $user);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC); // ruft ergebnis aus der db ab, ergebnis= assoziatives array -->(name und passwrt)

        if (!empty($result)) { //wenn benutzer gefunden wurde, also es nicht leer ist..
            $hashed_password = $result['password']; // Gehashtes Passwort abrufen und speichern in die var hashed_password

            // wenn das eingegebene Passwort mit dem gehashten Passwort übereinstimmt
            if (password_verify($password, $hashed_password)) { // hier statt == password_verify verwenden, weil das passwort gehasht ist
               $_SESSION['userID'] = $result['userID']; // Speichert userID aus der Datenbank in die Session
                //$_SESSION['name'] = $user; // Speichert auch den Benutzernamen
                return true;
            }
        }
        return false;
    }

    function register($user, $password)
    {
        // passwort wird gehasht bevor es in die db gespeichert wird, default gibt den algorithmus an der dafür verwendet wird
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO login (user, password) VALUES (:username, :password)");
        $stmt->bindValue(":username", $user);
        $stmt->bindValue(":password", $hashed_password);
        $stmt->execute();



    }

    public function getDB()
    {
        return $this->db; // Gibt die PDO-Verbindung zurück
    }

    public function createThread($threadName, $userID)
    {
        try {
            $stmt = $this->db->prepare("INSERT INTO forum_threads (name, userID) VALUES (?, ?)");
            $stmt->execute([$threadName, $userID]);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

}











