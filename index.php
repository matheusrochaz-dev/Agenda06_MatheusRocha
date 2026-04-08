<?php
include("conexao.php");

// BUSCA
$busca = "";
if (isset($_GET['busca'])) {
    $busca = $_GET['busca'];
}

// QUERY
$sql = "
SELECT 
    nome,
    nota1,
    nota2,
    nota3,
    nota4,
    (nota1 + nota2 + nota3 + nota4)/4 AS media
FROM alunoconcluinte
WHERE nome LIKE '%$busca%'
ORDER BY media DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Alunos</title>

<!-- CSS separado -->
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>📊 Alunos Concluintes</h1>

<form method="GET">
  <input type="text" name="busca" placeholder="Buscar aluno..." value="<?= $busca ?>">
  <button type="submit">Buscar</button>
</form>

<table>
  <tr>
    <th>Nome</th>
    <th>N1</th>
    <th>N2</th>
    <th>N3</th>
    <th>N4</th>
    <th>Média</th>
  </tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['nome']}</td>";
        echo "<td>{$row['nota1']}</td>";
        echo "<td>{$row['nota2']}</td>";
        echo "<td>{$row['nota3']}</td>";
        echo "<td>{$row['nota4']}</td>";
        echo "<td>" . number_format($row['media'], 2) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>Nenhum aluno encontrado</td></tr>";
}
?>

</table>

</body>
</html>

<?php
$conn->close();
?>