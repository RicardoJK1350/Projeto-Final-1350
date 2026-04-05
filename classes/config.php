<?php
// Arquivo que faz a conecção entre o banco de dados e o projeto.
// define os valores do banco de dados
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'jk123456');
define('DB_NAME', 'projetofinaldb');

// Parte do codigo que faz a conecção com o banco de dados
// Define variavel global db_connect que sera usado em outras paginas
function db_connect(){
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

session_start();
?>