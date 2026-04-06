<?php
session_start();
include "Conexão.php";


if($_SERVER["REQUEST_METHOD"] == "POST") {
    $cpf = $_POST["cpf"] ?? "";

    if(!empty($cpf)) {
        $stmt = $conn->prepare("SELECT * FROM clientes.new_table WHERE CPF = :cpf");
        $stmt->execute([':cpf' => $cpf]);
        
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);


        if($cliente){
            $_SESSION["cliente"] = $cliente;
            header("Location: resultado.php");
            exit;

        } else {
            echo json_encode(["erro" => "Cliente não encontrado"]);
        } 
            } else {
                    echo json_encode(["erro"=> "CPF inválido"]);
                    
        }
        
} 

        
        
   

?>


