<?php

require 'conexao.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $idade = $_POST['idade'] ?? '';

    if(!empty($nome) && !empty($idade)) {
        try {
            $sql = "INSERT INTO pessoas (nome, idade) VALUES (:nome, :idade)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':idade', $idade);
            $stmt->execute();
            echo "Pessoa cadastrada com sucesso!";
        } catch (PDOException $e) {
            echo "Erro ao cadastrar pessoa: " . $e->getMessage();
        }
    } else {
        echo "Por favor, preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Pessoa</title>
</head>
<body>
    <h2>Cadastrar Novo Registro</h2>

    <form action="cadastrar.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="idade">Idade:</label>
        <input type="number" id="idade" name="idade" required><br><br>

        <input type="submit" value="Cadastrar">
    </form>

    <br>
    <a href="index.php">Voltar Para a Página Inicial</a>

</body>
</html>