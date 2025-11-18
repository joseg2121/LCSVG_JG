<?php
session_start();
include('includes/conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE email=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($senha, $user['senha'])) {
            $_SESSION['nome'] = $user['nome'];
            header("Location: index.php");
        } else {
            echo "<p>Senha incorreta!</p>";
        }
    } else {
        echo "<p>Usuário não encontrado!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Viagens</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<button onclick="history.back()">Voltar</button>
<h2>Login</h2>
<form method="POST">
    <label>Email:</label>
    <input type="email" name="email" required><br>
    <label>Senha:</label>
    <input type="password" name="senha" required><br>
    <button type="submit">Entrar</button>
</form>
</body>
</html>
