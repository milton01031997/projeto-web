<?php
session_start();
require_once 'conexao/conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"] ?? "";
    $senha_digitada = $_POST["senha"] ?? "";
    
    // Query
    $sql = "SELECT * FROM usuarios WHERE email = ?";

    // Prepara a consulta
    $stmt = $pdo->prepare($sql);

    // Executa passando o email
    $stmt->execute([$email]);

    // Busca o usuário
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha_digitada, $usuario["senha"])) {

        $_SESSION["usuario"] = $usuario["email"];

        $mensagem = "✔ Login realizado com sucesso!";

        header("Location: conversor.php");
    } else {
        $mensagem = "❌ E-mail ou senha incorretos!";
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style/login.css">
</head>
<body>

<h2>Área de Login</h2>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Senha:</label><br>
    <input type="password" name="senha" required><br><br>

    <button type="submit">Entrar</button>
</form>

<button><a href="registro.php">Não tem conta? Registre-se!</a></button>

<p><?php echo $mensagem; ?></p>

</body>
</html>
