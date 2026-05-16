<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['nivel'] !== 'admin') {
    header('Location: login.php');
    exit();
}
?>