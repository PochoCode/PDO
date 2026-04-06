<?php
session_start();

if (!isset($_SESSION["cliente"]) ) {
    echo"Nenhum cliente encontrado .";
    exit;
}

$cliente = $_SESSION["cliente"];

?>

<h2>Dados do Cliente</h2>
<p><b>Nome:</b> <?=  $cliente["Nome_Cliente"]?></p>
<p><b>Email:</b><?=$cliente["Email"]?></p>
<p><b>CPF:</b><?=   $cliente["CPF"]?></p>
<p><b>Data de Nascimento:</b><?=   $cliente["Nacimento"]?></p>
<p><b>Idade:</b><?=   $cliente["Idade"]?></p>