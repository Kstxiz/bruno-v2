<?php
require "../auth/verifica.php";
require "../config/db.php";

if ($_SESSION['usuario']['perfil'] != 'admin') {
    die("Acesso negado");
}

$usuarios = $pdo->query("SELECT * FROM usuarios")->fetchAll();
?>

<h2>Lista de usuários</h2>

<table border="1">
<tr>
    <th>Nome</th>
    <th>Email</th>
    <th>Perfil</th>
</tr>

<?php foreach ($usuarios as $u): ?>
<tr>
    <td><?= $u['nome'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['perfil'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<a href="../index.php">Voltar para Home</a>