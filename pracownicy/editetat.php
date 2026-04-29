<?php
require_once 'database.php';

$errors = [];
$id = $_GET['id'] ?? null;
if (!$id) die("Brak ID etatu");

$stmt = $pdo->prepare("SELECT * FROM etaty WHERE NAZWA = ?");
$stmt->execute([$id]);
$etat = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$etat) die("Nie znaleziono etatu");

if (isset($_POST['submit'])) {
    if (empty($_POST['nazwa']))           $errors['nazwa']    = "Podaj nazwę etatu";
    if ($_POST['PLACA_OD'] === '')        $errors['PLACA_OD'] = "Podaj płacę od";
    elseif (!is_numeric($_POST['PLACA_OD'])) $errors['PLACA_OD'] = "Wartość musi być liczbą";
    if ($_POST['PLACA_DO'] === '')        $errors['PLACA_DO'] = "Podaj płacę do";
    elseif (!is_numeric($_POST['PLACA_DO'])) $errors['PLACA_DO'] = "Wartość musi być liczbą";
    if (empty($errors) && $_POST['PLACA_OD'] > $_POST['PLACA_DO'])
        $errors['PLACA_DO'] = "Płaca do musi być większa lub równa płacy od";

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE etaty SET NAZWA=:nazwa, PLACA_OD=:od, PLACA_DO=:do WHERE NAZWA=:id");
        $stmt->execute([':nazwa' => $_POST['nazwa'], ':od' => $_POST['PLACA_OD'], ':do' => $_POST['PLACA_DO'], ':id' => $id]);
        header("Location: index.php?kategoria=etaty");
        exit;
    }
}
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edytuj etat</title>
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
    <a href="index.php?kategoria=etaty" class="back-link"><i class="bi bi-arrow-left"></i> Powrót do listy</a>
    <h2><i class="bi bi-pencil-square"></i> Edytuj etat</h2>

    <form method="post" novalidate>
        <div class="mb-3">
            <label class="form-label">Nazwa etatu</label>
            <input type="text" name="nazwa" class="form-control <?= isset($errors['nazwa']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['nazwa'] ?? $etat['NAZWA']) ?>">
            <div class="invalid-feedback"><?= $errors['nazwa'] ?? '' ?></div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Płaca od (zł)</label>
                <input type="text" name="PLACA_OD" class="form-control <?= isset($errors['PLACA_OD']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['PLACA_OD'] ?? $etat['PLACA_OD']) ?>">
                <div class="invalid-feedback"><?= $errors['PLACA_OD'] ?? '' ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Płaca do (zł)</label>
                <input type="text" name="PLACA_DO" class="form-control <?= isset($errors['PLACA_DO']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['PLACA_DO'] ?? $etat['PLACA_DO']) ?>">
                <div class="invalid-feedback"><?= $errors['PLACA_DO'] ?? '' ?></div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i>Zapisz zmiany</button>
            <a href="index.php?kategoria=etaty" class="btn btn-outline-secondary" style="border-radius:8px;font-size:.875rem;padding:9px 20px;">Anuluj</a>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
