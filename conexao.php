<?php

//configuração com banco de dados xampp
$host = '127.0.0.1';
$dbname = 'banco';
$username = 'root';
$password = '';

try{
    //Criação da conexão PDO
    $pdo = new PDO(dsn: "mysql:host=$host;dbname=$dbname;charset:UTF8",username:$username,password:$password);
    $pdo->setAttribute(attribute:PDO::ATTR_ERRMODE, value:PDO::ERRMODE_EXCEPTION);
}catch (PDOException $e){
    //Mensagem de erro caso a conexão falhe
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

?>