<?php
require_once 'database.php';

if(isset($_GET['id'])){
    $stmt = $pdo->prepare("DELETE FROM zespoly WHERE ID_ZESP = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: index.php?kategoria=zatrudnienia");
exit;