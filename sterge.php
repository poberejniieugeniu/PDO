<?php
require __DIR__ . '/conexiune.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verificaFormular();

$idelev = filter_input(INPUT_POST, 'idelev', FILTER_VALIDATE_INT);
if (!$idelev || $idelev < 1) {
    exit('ID-ul elevului este invalid.');
}

// DELETE: ștergem DOAR elevul cu ID-ul ales.
$cerere = $pdo->prepare('DELETE FROM elevi WHERE idelev = :idelev');
$cerere->execute(['idelev' => $idelev]);

$cerere = null;
$pdo = null;
header('Location: index.php?rezultat=sters');
exit;