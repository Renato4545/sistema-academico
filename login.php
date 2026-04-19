<?php
include "config.php";

if ($_POST) {

    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {

        $_SESSION['user'] = $user;

        /*if ($user['role'] == 'aluno') {
            header("Location: /sistema_academico/aluno/dashboard.php");
            exit;
        } elseif ($user['role'] == 'gestor') {
            header("Location: /sistema_academico/gestor/dashboard.php");
            exit;
        } else {
            header("Location: /sistema_academico/funcionario/dashboard.php");
            exit;
        }*/

        header("Location: /sistema_academico/dashboard.php");
        exit;

    } else {
        echo "Login inválido";
    }
}
?>

<form method="POST">
Email: <input name="email"><br>
Password: <input type="password" name="password"><br>
<button>Login</button>
</form>