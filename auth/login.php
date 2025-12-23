<?php
session_start();
require "../config/db.php";

if ($_POST) {
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);

    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
    $sql->execute([$email, $senha]);

    if ($sql->rowCount() == 1) {
        $_SESSION['usuario'] = $sql->fetch();
        header("Location: ../index.php");
    } else {
        echo "Login inválido";
    }
}
?>

<form method="post">
    Email: <input type="email" name="email"><br>
    Senha: <input type="password" name="senha"><br>
    <button>Entrar</button>
</form>
