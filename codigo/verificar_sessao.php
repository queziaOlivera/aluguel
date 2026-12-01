<?php
session_start();

if (!isset($_SESSION['idcliente'])) {
    header("Location: index.php");
    exit;
}
?>