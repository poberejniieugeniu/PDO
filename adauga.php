<?php
    require __DIR__ . '/conexiune.php';
    if($_SERVER['REQUEST_METHOD']!=='POST'){
        header('Location: index.php');
        exit();
    }
    verificaFormular();
    //preluam datele transmise din formular
    $nume=trim((string) ($_POST['nume'] ?? ''));
    $prenume=trim((string) ($_POST['prenume'] ?? ''));
    $gen=(string) ($_POST['gen'] ?? '');
    $dob=(string) ($_POST['dob'] ?? '');
    //$data=DateTimeImmutable::createFromFormat(!'Y-m-d',$dob);
    //preluam datele transmise din formular
    if($nume==='' || $prenume === '' || strlen($nume)>100 || 
    strlen($prenume)>100 || !in_array($gen,['M','F'],true)){
        exit('Date incorecte. Intoarcete la formular si verifica toate campurile');
    }
    //inseram inregistrarea
    $sql = 'INSERT INTO elevi(nume, prenume, gen, dob)
            VALUES(:nume,:prenume,:gen,:dob)';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'nume'=>$nume,
        'prenume'=>$prenume,
        'gen'=>$gen,
        'dob'=>$dob,
    ]);

    //inchidem conexiunea
    $cerere=null;
    $pdo=null;
    header('Location: index.php?rezultat=adaugat');
    exit;
?>