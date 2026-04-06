 <?php
    define('HOST','127.0.0.1');

    define('PORT','3306');
    define('DATABASE','clientes');
    define('USER','root');
    define('PASSWORD','123456');

    try {
    // A string de conexão (DSN) leva apenas o host, porta e banco de dados.
    // O usuário e a senha entram como o 2º e 3º parâmetros da função.
    $conn = new PDO("mysql:host=" . HOST . ";port=" . PORT . ";dbname=" . DATABASE, USER, PASSWORD);
    
    // Opcional: Ativar alertas de erro para facilitar o debug
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conectado com sucesso!"; 
} catch(PDOException $e) {
    echo "A conexão falhou por -> " . $e->getMessage();
}
    ?>