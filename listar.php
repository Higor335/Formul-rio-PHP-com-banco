<?php

require 'conexao.php';

$sql = "SELECT id, nome, idade FROM pessoas";

$stmt = $pdo->query($sql);

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($rows) > 0) {

    echo "<h1>Lista de Pessoas</h1>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Nome</th><th>Idade</th></tr>";

    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['nome']}</td>";
        echo "<td>{$row['idade']}</td>";
        echo "</tr>";
    }

    echo "</table>";

} else {
    echo "Nenhuma pessoa encontrada.";
}