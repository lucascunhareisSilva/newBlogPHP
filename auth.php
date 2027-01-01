<?php
// Porteiro de sessão: só libera quem passou pelo index.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['liberado'])) {
    // Não passou pelo index.php → manda de volta pra ele
    header("Location: /bloogpessoal/index.php");
    exit();
}