<?php
include '../components/botao.php';
require "auth/verifica.php";

$perfil = $_SESSION['usuario']['perfil'];
?>

<h2>Bem-vindo, <?= $_SESSION['usuario']['nome'] ?></h2>

<?php if ($perfil == 'admin'): ?>
    <a href="admin/listar_usuarios.php">Gerenciar usuários</a>
<?php endif; ?>

<br>
<a href="usuario/editar_meus_dados.php">Editar meus dados</a><br>
<a href="auth/logout.php">Sair</a>
