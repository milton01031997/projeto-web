<?php
// Inicia a sessão caso você queira usar mensagens de sessão futuramente
session_start();

require_once "conexao/conexao.php";

$mensagem = '';

// Se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome  = ($_POST["nome"]);
    $email = ($_POST["email"]);
    $senha_digitada = ($_POST["senha"]);

    // Verificar se o e-mail já está cadastrado
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $mensagem = "E-mail já cadastrado!";
    } else {
        // Criptografar senha
        $senha_hash = password_hash($senha_digitada, PASSWORD_DEFAULT);

        // Inserir novo usuário
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$nome, $email, $senha_hash])) {
            $mensagem = "Usuário registrado com sucesso!";
        } else {
            $mensagem = "Erro ao registrar usuário!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/registro.css">
</head>
<body>

    <h1>Área de Registro</h1>

    <p class ="Mensagem">
        <?= $mensagem ?>
    </p>

    <form method="POST">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>

        <button type="submit">Registrar</button>
    </form>

</body>
</html>
