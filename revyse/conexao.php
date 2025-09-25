<?php
$host = 'auth-db794.hstgr.io';          // ou o IP do seu servidor
$dbname = 'u451416913_g19';           // nome do banco de dados que você criou
$usuario = 'u451416913_g19';            // usuário do banco (padrão no XAMPP/WAMP)
$senha = 'Gp19@123';                  // senha do banco (em branco no XAMPP padrão)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    die("Erro na conexão: " . $erro->getMessage());
}
?>
