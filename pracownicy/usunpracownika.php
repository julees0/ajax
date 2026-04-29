<?php
require_once 'database.php';

if(isset($_GET['id'])){
    $stmt = $pdo->prepare("DELETE FROM pracownicy WHERE ID_PRAC = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: index.php?kategoria=pracownicy");
exit;