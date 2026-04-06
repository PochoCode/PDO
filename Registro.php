<?php
include "Conexão.php";

if ( $_SERVER["REQUEST_METHOD"] == "POST" ) {
    $clientes = $_POST["clientes"] ?? [];

    if ( !empty( $clientes ) ) {

    foreach ($clientes as $cliente) {
        $nome = $cliente["nome"];
        $email = $cliente["email"];
        $cpf = $cliente["cpf"];
        $dataNascimento = $cliente["dataNascimento"];
        $idade = $cliente["idade"];

        $sql = "INSERT INTO clientes.new_table (Nome_Cliente, Email, CPF, Nacimento, Idade) 
        VALUES('$nome' , '$email' , '$cpf' , '$dataNascimento' , '$idade')";

        $conn->query($sql);

    }
    echo "Clientes cadastrados com sucesso!";
}
}
?>
