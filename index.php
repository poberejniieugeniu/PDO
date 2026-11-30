<?php

require __DIR__ . '/conexiune.php';

// READ: citim elevii din tabelă.
$interogare = $pdo->query(
    'SELECT idelev, nume, prenume, gen, dob, data_added FROM elevi ORDER BY nume'
);

$elevi = $interogare->fetchAll();

// A2: deconectare explicită, după ce am terminat interogarea.
$interogare = null;
$pdo = null;

$mesaje = [
    'adaugat' => 'Elevul a fost adăugat.',
    'modificat' => 'Datele elevului au fost modificate.',
    'sters' => 'Elevul a fost șters.'
];

$rezultat = (string) ($_GET['rezultat'] ?? '');

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD elevi — PDO</title>
    <link rel="stylesheet" href="stil.css">
    <style>
        :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --success-border: #a7f3d0;
            --radius: 12px;
            --shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 32px 16px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        main {
            max-width: 1080px;
            margin: 0 auto;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        main > p {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .mesaj {
            background: var(--success-bg);
            color: var(--success-text);
            border: 1px solid var(--success-border);
            padding: 12px 16px;
            border-radius: var(--radius);
            font-weight: 500;
            margin-bottom: 24px;
        }

        section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow);
        }

        h2 {
            margin: 0 0 18px;
            font-size: 1.15rem;
            font-weight: 600;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .formular {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .formular label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text);
        }

        .formular input,
        .formular select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text);
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .formular input:focus,
        .formular select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        button {
            cursor: pointer;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background-color 0.15s, transform 0.05s;
        }

        button:active {
            transform: translateY(1px);
        }

        .formular button[type="submit"] {
            background: var(--primary);
            color: #fff;
            height: 40px;
        }

        .formular button[type="submit"]:hover {
            background: var(--primary-hover);
        }

        .ajutor {
            margin: 14px 0 0;
            font-size: 0.85rem;
            color: var(--muted);
        }

        .tabel-scroll {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        thead th {
            background: #f8fafc;
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .actiuni {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .actiuni a {
            display: inline-block;
            text-decoration: none;
            background: #eff6ff;
            color: var(--primary);
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: background-color 0.15s;
        }

        .actiuni a:hover {
            background: #dbeafe;
        }

        .actiuni form {
            margin: 0;
            display: inline;
        }

        button.pericol {
            background: #fef2f2;
            color: var(--danger);
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        button.pericol:hover {
            background: var(--danger);
            color: #fff;
        }
    </style>
</head>

<body>
<main>

    <h1>Gestionarea elevilor</h1>
    <p>Baza de date: <strong>p2341</strong> — tabela: <strong>elevi</strong></p>

    <?php if (isset($mesaje[$rezultat])): ?>
        <p class="mesaj"><?= h($mesaje[$rezultat]) ?></p>
    <?php endif; ?>

    <section>
        <h2>1. Adaugă un elev (CREATE)</h2>

        <form action="adauga.php" method="post" class="formular">

            <input type="hidden" name="token_formular"
                   value="<?= h($_SESSION['token_formular']) ?>">

            <label>Nume
                <input type="text" name="nume" maxlength="100" required>
            </label>

            <label>Prenume
                <input type="text" name="prenume" maxlength="100" required>
            </label>

            <label>Gen
                <select name="gen" required>
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select>
            </label>

            <label>Data nașterii
                <input type="date" name="dob" required>
            </label>

            <button type="submit">Adaugă elevul</button>
        </form>

        <p class="ajutor">
            ID-ul și data adăugării nu se completează:
            sunt gestionate de baza de date.
        </p>
    </section>

    <section>
        <h2>2. Lista elevilor (READ)</h2>

        <div class="tabel-scroll">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nume</th>
                        <th>Prenume</th>
                        <th>Gen</th>
                        <th>Data nașterii</th>
                        <th>Data adăugării / modificării</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($elevi as $elev): ?>
                        <tr>
                            <td><?= h($elev['idelev']) ?></td>
                            <td><?= h($elev['nume']) ?></td>
                            <td><?= h($elev['prenume']) ?></td>
                            <td><?= h($elev['gen']) ?></td>
                            <td><?= h($elev['dob']) ?></td>
                            <td><?= h($elev['data_added']) ?></td>

                            <td class="actiuni">
                                <a href="modifica.php?id=<?= urlencode((string) $elev['idelev']) ?>">
                                    Modifică
                                </a>

                                <form action="sterge.php" method="post"
                                      onsubmit="return confirm('Ștergi acest elev?');">

                                    <input type="hidden" name="token_formular"
                                           value="<?= h($_SESSION['token_formular']) ?>">

                                    <input type="hidden" name="idelev"
                                           value="<?= h($elev['idelev']) ?>">

                                    <button type="submit" class="pericol">
                                        Șterge
                                    </button>
                                </form>
                                                       </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$elevi): ?>
                        <tr>
                            <td colspan="7">Nu există elevi în tabelă.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>