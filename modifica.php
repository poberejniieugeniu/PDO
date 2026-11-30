<?php
require __DIR__ . '/conexiune.php';

// ID-ul elevului transmis prin link (GET) sau prin formular (POST).
$idelev = filter_input(
    INPUT_POST,
    'idelev',
    FILTER_VALIDATE_INT
) ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idelev || $idelev < 1) {
    exit('ID-ul elevului este invalid.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificaFormular();

    $nume = trim((string) ($_POST['nume'] ?? ''));
    $prenume = trim((string) ($_POST['prenume'] ?? ''));
    $gen = (string) ($_POST['gen'] ?? '');
    $dob = (string) ($_POST['dob'] ?? '');
   // $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dob);

    if ($nume === '' || $prenume === '' || strlen($nume) > 100 || strlen($prenume) > 100
        || !in_array($gen, ['M', 'F'], true)) {
        exit('Date incorecte. Întoarce-te la formular și verifică toate câmpurile.');
    }

    // UPDATE: modificăm elevul cu ID-ul indicat.
    $sql = 'UPDATE elevi SET nume = :nume, prenume = :prenume,
    gen = :gen, dob = :dob WHERE idelev = :idelev';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'nume' => $nume,
        'prenume' => $prenume,
        'gen' => $gen,
        'dob' => $dob,
        'idelev' => $idelev
    ]);

    $cerere = null;
    $pdo = null;
    header('Location: index.php?rezultat=modificat');
    exit;
}

// READ: încărcăm datele elevului care urmează să fie modificat.
$cerere = $pdo->prepare(
    'SELECT idelev, nume, prenume, gen, dob FROM elevi WHERE idelev = :idelev'
);
$cerere->execute(['idelev' => $idelev]);
$elev = $cerere->fetch();
$cerere = null;
$pdo = null;

if (!$elev) {
    exit('Elevul nu a fost găsit.');
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifică elevul</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>
    <main>
        <h1>Modifică elevul #<?= h($elev['idelev']) ?></h1>
        <form action="modifica.php" method="post" class="formular">
            <input type="hidden" name="token_formular" value="<?= h($_SESSION['token_formular']) ?>">
            <input type="hidden" name="idelev" value="<?= h($elev['idelev']) ?>">

            <label>Nume
                <input type="text" name="nume" maxlength="100" value="<?= h($elev['nume']) ?>" required>
            </label>

            <label>Prenume
                <input type="text" name="prenume" maxlength="100" value="<?= h($elev['prenume']) ?>" required>
            </label>

            <label>Gen
                <select name="gen">
                    <option value="M" <?= $elev['gen'] === 'M' ? 'selected' : '' ?>>M</option>
                    <option value="F" <?= $elev['gen'] === 'F' ? 'selected' : '' ?>>F</option>
                </select>
            </label>

            <label>Data nașterii
                <input type="date" name="dob" value="<?= h($elev['dob']) ?>" required>
            </label>

            <button type="submit">Salvează modificările</button>
        </form>

        <p><a href="index.php">Înapoi la lista elevilor</a></p>
    </main>
</body>
</html>