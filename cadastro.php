<?php
include "conexao.php";
 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $telefone = preg_replace('/\D/', '', $_POST["telefone"]); // só números
    $email = trim($_POST["email"]);
 
    $stmt = $conexao->prepare(
        "INSERT INTO contatos (nome, telefone, email) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $nome, $telefone, $email);
 
    if ($stmt->execute()) {
        $mensagem = "Contato cadastrado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar: " . $conexao->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Contato</title>
</head>
<body>
    <h1>Cadastrar Contato</h1>
 
    <?php if (isset($mensagem)) echo "<p><strong>$mensagem</strong></p>"; ?>
 
    <form method="POST" action="cadastro.php">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
 
        <label>Telefone (DDD + número):</label><br>
        <input type="text" name="telefone" required><br><br>
 
        <label>E-mail:</label><br>
        <input type="email" name="email"><br><br>
 
        <button type="submit">Salvar</button>
    </form>
 
    <p><a href="consulta.php">Ver contatos cadastrados</a></p>
</body>
</html>