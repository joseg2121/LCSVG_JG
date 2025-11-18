<?php
include('includes/conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senha);

    if ($stmt->execute()) {
        echo "<p>Cadastro realizado com sucesso! <a href='login.php'>Faça login</a></p>";
    } else {
        echo "<p>Erro ao cadastrar: " . $stmt->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro - Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<button onclick="history.back()">Voltar</button>
<h2>Cadastro</h2>
<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required><br>
    <label>Email:</label>
    <input type="email" name="email" required><br>
    <label>Senha:</label>
    <input type="password" name="senha" required><br>
    <button type="submit">Cadastrar</button>
</form>
</body>
</html>
