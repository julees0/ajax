<?php
require_once 'database.php';

$kategoria = $_GET['kategoria'] ?? 'pracownicy';
$search = $_POST['search'] ?? '';
$submit = isset($_POST['submit']);

if ($kategoria == 'pracownicy') {
    if ($submit && $search != '') {
        $stmt = $pdo->prepare("SELECT * FROM pracownicy WHERE IMIE LIKE :imie OR NAZWISKO LIKE :nazwisko");
        $stmt->bindValue(':imie', '%' . $search . '%', PDO::PARAM_STR);
        $stmt->bindValue(':nazwisko', '%' . $search . '%', PDO::PARAM_STR);
        $stmt->execute();
    } else {
        $stmt = $pdo->query("SELECT * FROM pracownicy");
    }
} elseif ($kategoria == 'etaty') {
    $stmt = $pdo->query("SELECT * FROM etaty");
} elseif ($kategoria == 'zatrudnienia') {
    $stmt = $pdo->query("SELECT * FROM zespoly");
}
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1a1d23;
            --sidebar-width: 240px;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
        }
        body { background: #f4f6fb; font-family: 'Segoe UI', sans-serif; }

        /* SIDEBAR */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
        }
        .sidebar-logo {
            padding: 24px 20px 16px;
            color: #fff;
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: .5px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-logo span { color: #818cf8; }
        .sidebar-nav { padding: 16px 12px; flex: 1; }
        .sidebar-label {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #6b7280;
            padding: 8px 8px 4px;
        }
        .nav-link-side {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #9ca3af;
            text-decoration: none;
            font-size: .9rem;
            transition: background .15s, color .15s;
            margin-bottom: 2px;
        }
        .nav-link-side i { font-size: 1.05rem; }
        .nav-link-side:hover { background: rgba(255,255,255,.06); color: #fff; }
        .nav-link-side.active { background: var(--accent); color: #fff; }

        /* MAIN */
        #main { margin-left: var(--sidebar-width); }

        /* TOPBAR */
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 28px;
            height: 60px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar h5 { margin: 0; font-weight: 600; color: #111827; font-size: 1rem; }

        /* CONTENT */
        .content-area { padding: 28px; }

        /* CARD TABLE */
        .card-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,.07);
            overflow: hidden;
        }
        .card-table-header {
            padding: 18px 22px;
            border-bottom: 1px solid #f3f4f6;
            display: flex; align-items: center; justify-content: space-between;
            flex-wrap: wrap; gap: 12px;
        }
        .card-table-title { font-weight: 600; color: #111827; font-size: .95rem; }

        /* TABLE */
        .table { margin: 0; }
        .table thead th {
            background: #f9fafb;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 16px;
            font-weight: 600;
        }
        .table tbody td {
            padding: 13px 16px;
            color: #374151;
            font-size: .875rem;
            vertical-align: middle;
            border-color: #f3f4f6;
        }
        .table tbody tr:hover { background: #fafafa; }

        /* SEARCH */
        .search-wrap { display: flex; gap: 8px; }
        .search-wrap .form-control {
            border-radius: 8px;
            font-size: .875rem;
            border-color: #e5e7eb;
            min-width: 200px;
        }
        .search-wrap .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(79,70,229,.12); }

        /* BUTTONS */
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 8px; font-size: .85rem; }
        .btn-accent:hover { background: var(--accent-hover); color: #fff; }
        .btn-sm { font-size: .78rem; padding: 4px 10px; border-radius: 6px; }

        /* BADGE */
        .badge-id {
            display: inline-block;
            background: #ede9fe;
            color: #6d28d9;
            border-radius: 5px;
            padding: 2px 8px;
            font-size: .75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-logo">Panel <span>HR</span></div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Zarządzanie</div>
        <a href="?kategoria=pracownicy" class="nav-link-side <?= $kategoria=='pracownicy' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Pracownicy
        </a>
        <a href="?kategoria=etaty" class="nav-link-side <?= $kategoria=='etaty' ? 'active' : '' ?>">
            <i class="bi bi-briefcase-fill"></i> Etaty
        </a>
        <a href="?kategoria=zatrudnienia" class="nav-link-side <?= $kategoria=='zatrudnienia' ? 'active' : '' ?>">
            <i class="bi bi-building"></i> Zespoły
        </a>
    </nav>
</div>

<!-- MAIN -->
<div id="main">
    <div class="topbar">
        <h5>
            <?php
            if ($kategoria == 'pracownicy') echo '<i class="bi bi-people-fill me-2 text-indigo-500"></i>Lista pracowników';
            elseif ($kategoria == 'etaty') echo '<i class="bi bi-briefcase-fill me-2"></i>Etaty';
            else echo '<i class="bi bi-building me-2"></i>Zespoły';
            ?>
        </h5>
        <div>
            <?php if ($kategoria == 'pracownicy'): ?>
                <a href="dodajpracownika.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Dodaj pracownika</a>
            <?php elseif ($kategoria == 'etaty'): ?>
                <a href="dodajetat.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Dodaj etat</a>
            <?php else: ?>
                <a href="dodajzespol.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg me-1"></i>Dodaj zespół</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="content-area">
        <div class="card-table">
            <div class="card-table-header">
                <span class="card-table-title">
                    <?php
                    if ($kategoria == 'pracownicy') echo 'Wszyscy pracownicy';
                    elseif ($kategoria == 'etaty') echo 'Lista etatów';
                    else echo 'Lista zespołów';
                    ?>
                </span>

                <?php if ($kategoria == 'pracownicy'): ?>
                <form method="post" class="search-wrap mb-0">
                    <input type="text" class="form-control" name="search" placeholder="Szukaj pracownika…" value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" name="submit" class="btn btn-accent">Szukaj</button>
                </form>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                        <?php
                        if ($kategoria == 'pracownicy') {
                            echo '<th>ID</th><th>Imię</th><th>Nazwisko</th><th>Etat</th><th>ID szefa</th><th>Zatrudniony</th><th>Płaca podst.</th><th>Płaca dod.</th><th>Zespół</th><th>Akcje</th>';
                        } elseif ($kategoria == 'etaty') {
                            echo '<th>Nazwa etatu</th><th>Płaca od</th><th>Płaca do</th><th>Akcje</th>';
                        } elseif ($kategoria == 'zatrudnienia') {
                            echo '<th>ID</th><th>Zespół</th><th>Adres</th><th>Akcje</th>';
                        }
                        ?>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($stmt as $row): ?>
                        <tr>
                        <?php if ($kategoria == 'pracownicy'): ?>
                            <td><span class="badge-id"><?= $row['ID_PRAC'] ?></span></td>
                            <td><?= htmlspecialchars($row['IMIE']) ?></td>
                            <td><strong><?= htmlspecialchars($row['NAZWISKO']) ?></strong></td>
                            <td><?= htmlspecialchars($row['ETAT']) ?></td>
                            <td><?= $row['ID_SZEFA'] ? '<span class="badge-id">'.$row['ID_SZEFA'].'</span>' : '<span class="text-muted">—</span>' ?></td>
                            <td><?= htmlspecialchars($row['ZATRUDNIONY']) ?></td>
                            <td><?= number_format($row['PLACA_POD'], 2, ',', ' ') ?> zł</td>
                            <td><?= $row['PLACA_DOD'] ? number_format($row['PLACA_DOD'], 2, ',', ' ').' zł' : '<span class="text-muted">—</span>' ?></td>
                            <td><span class="badge-id"><?= $row['ID_ZESP'] ?></span></td>
                            <td>
                                <a href="edytujpracownika.php?id=<?= $row['ID_PRAC'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <a href="usunpracownika.php?id=<?= $row['ID_PRAC'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Na pewno usunąć?')"><i class="bi bi-trash"></i></a>
                            </td>
                        <?php elseif ($kategoria == 'etaty'): ?>
                            <td><strong><?= htmlspecialchars($row['NAZWA']) ?></strong></td>
                            <td><?= number_format($row['PLACA_OD'], 2, ',', ' ') ?> zł</td>
                            <td><?= number_format($row['PLACA_DO'], 2, ',', ' ') ?> zł</td>
                            <td>
                                <a href="editetat.php?id=<?= urlencode($row['NAZWA']) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <a href="deleteetat.php?id=<?= urlencode($row['NAZWA']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Na pewno usunąć?')"><i class="bi bi-trash"></i></a>
                            </td>
                        <?php elseif ($kategoria == 'zatrudnienia'): ?>
                            <td><span class="badge-id"><?= $row['ID_ZESP'] ?></span></td>
                            <td><strong><?= htmlspecialchars($row['NAZWA']) ?></strong></td>
                            <td><?= htmlspecialchars($row['ADRES']) ?></td>
                            <td>
                                <a href="editzespol.php?id=<?= $row['ID_ZESP'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                <a href="deletezespol.php?id=<?= $row['ID_ZESP'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Na pewno usunąć?')"><i class="bi bi-trash"></i></a>
                            </td>
                        <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
