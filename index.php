<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="style/index.css">
    <title>Login</title>
</head>
<body class="index-page">

<h2>Login</h2>
<form action="action.php" method="POST" class="login-form">
    username: <input type="text" name="username"> <br>
    password: <input type="password" name="password"> <br>
    <button type="submit" name="Login" value="Login">Login</button>
</form>

<?php
if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) echo "Fehler beim Login!";
    if ($_GET['error'] == 2) echo "Noch nicht registriert!";
}
?>

<h2>Register</h2>
<form action="action.php" method="POST" class="register-form">
    username: <input type="text" name="username"><br>
    password: <input type="password" name="password"><br>

    <button type="submit" name="Register" value="Register">Register</button>
</form>

</body>
</html>

