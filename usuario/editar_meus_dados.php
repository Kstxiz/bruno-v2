<?php
include '../components/botao.php';
require "../auth/verifica.php";
require "../config/db.php";

$id = $_SESSION['usuario']['id'];

if ($_POST) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = $pdo->prepare("UPDATE usuarios SET nome=?, email=? WHERE id=?");
    $sql->execute([$nome, $email, $id]);

    echo "Dados atualizados!";
}

$sql = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$sql->execute([$id]);
$usuario = $sql->fetch();
?>

<form method="post">
    Nome: <input name="nome" value="<?= $usuario['nome'] ?>"><br>
    Email: <input name="email" value="<?= $usuario['email'] ?>"><br>
    <button>Salvar</button>
</form>

<?php
botao('Voltar para Home', '../index.php');
?>