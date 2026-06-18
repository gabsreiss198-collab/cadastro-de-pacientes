<?php
// Configurações de conexão
$host = "localhost";
$user = "root";   // usuário padrão do MySQL no XAMPP
$pass = "";       // senha padrão (vazia no XAMPP)
$db   = "hospital";

// Criando conexão
$conexao = new mysqli($host, $user, $pass, $db);

// Verificando se houve erro
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}
?>
