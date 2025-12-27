<?php
require 'db.php';

if (isset($_GET['tipo']) && isset($_GET['peso'])) {
    $tipo = $_GET['tipo'];
    $peso = $_GET['peso'];


    if (isset($_SESSION['user_id'])) {

        processarEntrega($_SESSION['user_id'], $tipo, $peso);

        header("Location: dashboard.php");
        exit;
    } 

    else {

        $_SESSION['entrega_pendente'] = [
            'tipo' => $tipo,
            'peso' => $peso
        ];
        

        header("Location: cadastro.php");
        exit;
    }
} else {

    header("Location: index.php");
    exit;
}
?>