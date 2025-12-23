<?php
/**
 * Uso:
 * include 'components/botao.php';
 * botao('Texto', 'pagina.php');
 */

function botao($texto, $link) {
    echo "<a href='$link' class='btn'>$texto</a>";
}