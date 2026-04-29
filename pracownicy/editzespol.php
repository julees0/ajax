<?php
require_once 'database.php';

$errors = [];
$id = $_GET['id'] ?? null;
if (!$id) die("Brak ID zespołu");

$stmt = $pdo->prepare("SELECT * FROM zespoly WHERE ID_ZESP = ?");
$stmt->execute([$id]);
$zesp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$zesp) die("Nie znaleziono zespołu");

if (isset($_POST['submit'])) {
    if (empty($_POST['nazwa'])) $errors['nazwa'] = "Podaj nazwę zespołu";
    if (empty($_POST['adres'])) $errors['adres'] = "Podaj adres";

    if (!empty($_POST['id_szefa'])) {
        $stmt2 = $pdo->prepare("SELECT COUNT(*) FROM pracownicy WHERE ID_PRAC = ?");
        $stmt2->execute([$_POST['id_szefa']]);
        if ($stmt2->fetchColumn() == 0) $errors['id_szefa'] = "Wybrany szef nie istnieje";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE zespoly SET NAZWA=:nazwa, ADRES=:adres WHERE ID_ZESP=:id");
        $stmt->execute([':nazwa' => $_POST['nazwa'], ':adres' => $_POST['adres'], ':id' => $id]);
        header("Location: index.php?kategoria=zatrudnienia");
        exit;
    }
}
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edytuj zespół</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --accent: #4f46e5; --accent-hover: #4338ca; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.07); padding: 36px 40px; max-width: 480px; margin: 60px auto; }
        .form-card h2 { font-size: 1.2rem; font-weight: 700; color: #111827; margin-bottom: 28px; display: flex; align-items: center; gap: 10px; }
        .form-card h2 i { color: var(--accent); font-size: 1.3rem; }
        .form-label { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .6px; color: #6b7280; margin-bottom: 5px; }
        .form-control { border-radius: 8px; border-color: #e5e7eb; font-size: .875rem; padding: 9px 12px; }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 8px; padding: 9px 22px; font-size: .875rem; }
        .btn-accent:hover { background: var(--accent-hover); color: #fff; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; text-decoration: none; font-size: .82rem; margin-bottom: 20px; }
        .back-link:hover { color: var(--accent); }
    </style>
</head>
<body>
<div class="form-card">
    <a href="index.php?kategoria=zatrudnienia" class="back-link"><i class="bi bi-arrow-left"></i> Powrót do listy</a>
    <h2><i class="bi bi-pencil-square"></i> Edytuj zespół</h2>

    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Nazwa zespołu</label>
            <input type="text" name="nazwa" class="form-control <?= isset($errors['nazwa']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['nazwa'] ?? $zesp['NAZWA']) ?>">
            <div class="invalid-feedback"><?= $errors['nazwa'] ?? '' ?></div>
        </div>

        <div class="mb-4">
            <label class="form-label">Adres</label>
            <input type="text" name="adres" class="form-control <?= isset($errors['adres']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['adres'] ?? $zesp['ADRES']) ?>">
            <div class="invalid-feedback"><?= $errors['adres'] ?? '' ?></div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i>Zapisz zmiany</button>
            <a href="index.php?kategoria=zatrudnienia" class="btn btn-outline-secondary" style="border-radius:8px;font-size:.875rem;padding:9px 20px;">Anuluj</a>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
