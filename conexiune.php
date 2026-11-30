<?php
//am definit variabilele de conexiune
    $host="localhost";
    $db="p2341";
    $user="root";
    $pass="";
    //incerc sa ma conectez la baza de date
    try{
        $pdo = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES=>false
            ]
        );
    }
    catch(PDOException $eroare){
        exit("Conexiunea a esuta. Verifica dtele de conectare ");
    }
    //ca sa ne protejam contra la html inclus in baza de date si afisat utilizatorului
    function h($valoare):string
    {
        return htmlspecialchars((string) $valoare, ENT_QUOTES, 'UTF-8');
    }
    //cream un token contra la csrf - Cross Site Request Forgery
    session_start();
    //verificam daca tokenul nu exista
    if(!isset($_SESSION['token_formular'])){
        //daca nu exista in cream 
        $_SESSION['token_formular']=bin2hex(random_bytes(16));
        /*
            random_bytes(16) - genereaa random 16 biti
            bin2hex - converteste in caractere hexazecimale 
        */
    }
    //verificam daca cel care e logat e cel care a transmis formularul 
    function verificaFormular():void{
        $trimis = (string) $_POST['token_formular'] ?? '';
        if(!hash_equals($_SESSION['token_formular'],$trimis)){
            http_response_code(403);
            exit("Formularul este invalid. Mai transmite datele inca o data");
        }
    }
?>