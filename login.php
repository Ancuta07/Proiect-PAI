<?php
session_start();
include "db.php";

$message = "";

// LOGIN
if (isset($_POST['login'])) {
    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    $query = $cnx->prepare(
        "SELECT * FROM users WHERE username=? AND password=? LIMIT 1"
    );
    $query->bind_param("ss", $user, $pass);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];   // 🔑 important
        header("Location: index.php");
        exit;
    } else {
        $message = "Date incorecte!";
    }
}


// REGISTER
if (isset($_POST['register'])) {
    $user = trim($_POST['new_user']);
    $pass = trim($_POST['new_pass']);
    $role = 'user'; // default user normal

    // verifică dacă există deja
    $check = $cnx->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $user);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $message = "Utilizatorul există deja!";
    } else {
        $query = $cnx->prepare(
            "INSERT INTO users (username, password, role) VALUES (?, ?, ?)"
        );
        $query->bind_param("sss", $user, $pass, $role);
        $query->execute();

        $message = "Cont creat cu succes!";
    }
}

?>
<link rel="stylesheet" href="style.css">
<!DOCTYPE html>
<html lang="ro">
<head>
<meta charset="UTF-8">
<title>Autentificare</title>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
body {
    background: linear-gradient(135deg, #0a0f24, #142048);
    font-family: Arial, sans-serif;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auth-wrapper {
    width: 420px;
}

.logo {
    text-align: center;
    margin-bottom: 20px;
}

.logo img {
    width: 80px;
    border-radius: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
}

.card {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    padding: 30px;
    border-radius: 16px;
    backdrop-filter: blur(10px);
    color: white;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    animation: fadeIn 0.5s ease-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

.tabs {
    display: flex;
    margin-bottom: 20px;
}

.tab {
    flex: 1;
    padding: 12px;
    text-align: center;
    background: rgba(255,255,255,0.15);
    cursor: pointer;
    font-weight: bold;
    border-radius: 10px;
    transition: 0.2s;
}

.tab.active {
    background: #00aaff;
    color: black;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    margin-top: 8px;
    margin-bottom: 15px;
    background: rgba(255,255,255,0.15);
    border: none;
    color: white;
    outline: none;
    font-size: 15px;
}

button {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #00aaff;
    color: black;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #55ccff;
}

.form-section {
    display: none;
}

.form-section.active {
    display: block;
}

#suggestions {
    display: none;
    font-size: 13px;
    color: #eee;
    background: rgba(0,0,0,0.4);
    padding: 5px;
    border-radius: 6px;
}

.message {
    text-align: center;
    margin-top: 12px;
    color: #ff8888;
}
</style>

<script>
$(document).ready(function(){

    // TAB SWITCHER
    $(".tab").click(function(){
        $(".tab").removeClass("active");
        $(this).addClass("active");

        let target = $(this).data("target");
        $(".form-section").removeClass("active");
        $("#" + target).addClass("active");
    });

    // Default: login tab
    $("#tab-login").addClass("active");
    $("#login-section").addClass("active");

    // AJAX username suggestions
    $("#loginUser").keyup(function(){
        let text = $(this).val();

        $.ajax({
            url : "searchUser.php",
            method: "POST",
            data: {query: text},
        });
    });
});
</script>

</head>
<body>

<div class="auth-wrapper">

    <div class="card">

        <div class="tabs">
            <div class="tab" id="tab-login" data-target="login-section">Login</div>
            <div class="tab" id="tab-register" data-target="register-section">Register</div>
        </div>

        <!-- LOGIN -->
        <div id="login-section" class="form-section">
            <form method="POST">
                <label>User:</label>
                <input type="text" name="user" id="loginUser" autocomplete="off">
                <div id="suggestions"></div>

                <label>Parola:</label>
                <input type="password" name="pass">

                <button type="submit" name="login">Autentificare</button>
            </form>
        </div>

        <!-- REGISTER -->
        <div id="register-section" class="form-section">
            <form method="POST">
                <label>User nou:</label>
                <input type="text" name="new_user">

                <label>Parolă:</label>
                <input type="password" name="new_pass">

                <button type="submit" name="register">Creează cont</button>
            </form>
        </div>

        <div class="message"><?= $message ?></div>

    </div>
</div>

</body>
</html>
