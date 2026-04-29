<?php
require_once 'database.php';

$errors = [];

$etaty    = $pdo->query("SELECT NAZWA FROM etaty")->fetchAll(PDO::FETCH_ASSOC);
$szefowie = $pdo->query("SELECT ID_PRAC, IMIE, NAZWISKO FROM pracownicy")->fetchAll(PDO::FETCH_ASSOC);
$zespoly  = $pdo->query("SELECT ID_ZESP, NAZWA FROM zespoly")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    if (empty($_POST['imie']))      $errors['imie']      = "Podaj imię";
    if (empty($_POST['nazwisko']))  $errors['nazwisko']  = "Podaj nazwisko";
    if (empty($_POST['etat']))      $errors['etat']      = "Wybierz etat";
    if (empty($_POST['data']))      $errors['data']      = "Podaj datę zatrudnienia";
    if (empty($_POST['zespol']))    $errors['zespol']    = "Wybierz zespół";

    if (!empty($_POST['szef'])) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pracownicy WHERE ID_PRAC = ?");
        $stmt->execute([$_POST['szef']]);
        if ($stmt->fetchColumn() == 0) $errors['szef'] = "Wybrany szef nie istnieje";
    }

    if ($_POST['placa_pod'] === '')          $errors['placa_pod'] = "Podaj płacę podstawową";
    elseif (!is_numeric($_POST['placa_pod'])) $errors['placa_pod'] = "Musi być liczbą";

    if ($_POST['placa_dod'] !== '' && !is_numeric($_POST['placa_dod']))
        $errors['placa_dod'] = "Musi być liczbą";

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO pracownicy (IMIE, NAZWISKO, ETAT, ID_SZEFA, ZATRUDNIONY, PLACA_POD, PLACA_DOD, ID_ZESP) VALUES (:imie,:nazwisko,:etat,:szef,:data,:placa_pod,:placa_dod,:zespol)");
        $stmt->execute([
            ':imie'      => $_POST['imie'],
            ':nazwisko'  => $_POST['nazwisko'],
            ':etat'      => $_POST['etat'],
            ':szef'      => $_POST['szef'] !== '' ? $_POST['szef'] : null,
            ':data'      => $_POST['data'],
            ':placa_pod' => $_POST['placa_pod'],
            ':placa_dod' => $_POST['placa_dod'] !== '' ? $_POST['placa_dod'] : null,
            ':zespol'    => $_POST['zespol'],
        ]);
        header("Location: index.php?kategoria=pracownicy");
        exit;
    }
}
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dodaj pracownika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --accent: #4f46e5; --accent-hover: #4338ca; }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.07); padding: 36px 40px; max-width: 600px; margin: 40px auto; }
        .form-card h2 { font-size: 1.2rem; font-weight: 700; color: #111827; margin-bottom: 28px; display: flex; align-items: center; gap: 10px; }
        .form-card h2 i { color: var(--accent); font-size: 1.3rem; }
        .form-label { font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .6px; color: #6b7280; margin-bottom: 5px; }
        .form-control, .form-select { border-radius: 8px; border-color: #e5e7eb; font-size: .875rem; padding: 9px 12px; }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,.12); }
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 8px; padding: 9px 22px; font-size: .875rem; }
        .btn-accent:hover { background: var(--accent-hover); color: #fff; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; text-decoration: none; font-size: .82rem; margin-bottom: 20px; }
        .back-link:hover { color: var(--accent); }
        .divider { border-top: 1px solid #f3f4f6; margin: 20px 0; }
        .section-title { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; margin-bottom: 14px; }
    </style>
</head>
<body>
<div class="form-card">
    <a href="index.php?kategoria=pracownicy" class="back-link"><i class="bi bi-arrow-left"></i> Powrót do listy</a>
    <h2><i class="bi bi-person-plus-fill"></i> Dodaj pracownika</h2>

    <form method="post" novalidate>
        <div class="section-title">Dane osobowe</div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Imię</label>
                <input type="text" name="imie" class="form-control <?= isset($errors['imie']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['imie'] ?? '') ?>">
                <div class="invalid-feedback"><?= $errors['imie'] ?? '' ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nazwisko</label>
                <input type="text" name="nazwisko" class="form-control <?= isset($errors['nazwisko']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['nazwisko'] ?? '') ?>">
                <div class="invalid-feedback"><?= $errors['nazwisko'] ?? '' ?></div>
            </div>
        </div>

        <div class="divider"></div>
        <div class="section-title">Zatrudnienie</div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Etat</label>
                <select name="etat" class="form-select <?= isset($errors['etat']) ? 'is-invalid' : '' ?>">
                    <option value="">-- wybierz etat --</option>
                    <?php foreach ($etaty as $e): ?>
                        <option value="<?= htmlspecialchars($e['NAZWA']) ?>" <?= (($_POST['etat'] ?? '') == $e['NAZWA']) ? 'selected' : '' ?>><?= htmlspecialchars($e['NAZWA']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= $errors['etat'] ?? '' ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Przełożony</label>
                <select name="szef" class="form-select <?= isset($errors['szef']) ? 'is-invalid' : '' ?>">
                    <option value="">Brak</option>
                    <?php foreach ($szefowie as $s): ?>
                        <option value="<?= $s['ID_PRAC'] ?>" <?= (($_POST['szef'] ?? '') == $s['ID_PRAC']) ? 'selected' : '' ?>><?= htmlspecialchars($s['IMIE'] . ' ' . $s['NAZWISKO']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= $errors['szef'] ?? '' ?></div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Zespół</label>
                <select name="zespol" class="form-select <?= isset($errors['zespol']) ? 'is-invalid' : '' ?>">
                    <option value="">-- wybierz --</option>
                    <?php foreach ($zespoly as $z): ?>
                        <option value="<?= $z['ID_ZESP'] ?>" <?= (($_POST['zespol'] ?? '') == $z['ID_ZESP']) ? 'selected' : '' ?>><?= htmlspecialchars($z['NAZWA']) ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= $errors['zespol'] ?? '' ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Data zatrudnienia</label>
                <input type="date" name="data" class="form-control <?= isset($errors['data']) ? 'is-invalid' : '' ?>" value="<?= $_POST['data'] ?? '' ?>">
                <div class="invalid-feedback"><?= $errors['data'] ?? '' ?></div>
            </div>
        </div>

        <div class="divider"></div>
        <div class="section-title">Wynagrodzenie</div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Płaca podstawowa (zł)</label>
                <input type="text" name="placa_pod" class="form-control <?= isset($errors['placa_pod']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['placa_pod'] ?? '') ?>">
                <div class="invalid-feedback"><?= $errors['placa_pod'] ?? '' ?></div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Płaca dodatkowa (zł)</label>
                <input type="text" name="placa_dod" class="form-control <?= isset($errors['placa_dod']) ? 'is-invalid' : '' ?>" value="<?= htmlspecialchars($_POST['placa_dod'] ?? '') ?>">
                <div class="invalid-feedback"><?= $errors['placa_dod'] ?? '' ?></div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" name="submit" class="btn btn-accent"><i class="bi bi-check-lg me-1"></i>Zapisz</button>
            <a href="index.php?kategoria=pracownicy" class="btn btn-outline-secondary" style="border-radius:8px;font-size:.875rem;padding:9px 20px;">Anuluj</a>
        </div>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
