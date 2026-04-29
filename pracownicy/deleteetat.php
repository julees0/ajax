<?php
require_once 'database.php';

if(isset($_GET['id'])){
    $stmt = $pdo->prepare("DELETE FROM etaty WHERE NAZWA = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: index.php?kategoria=etaty");
exit;