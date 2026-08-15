<?php
include "conexao.php";
 
$resultado = $conexao->query("SELECT nome, telefone, email FROM contatos ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Contatos Cadastrados</title>
</head>
<body>
    <h1>Contatos Cadastrados</h1>
 
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nome</th>
            <th>Telefone</th>
            <th>E-mail</th>
        </tr>
        <?php while ($linha = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($linha["nome"]); ?></td>
            <td><?php echo htmlspecialchars($linha["telefone"]); ?></td>
            <td><?php echo htmlspecialchars($linha["email"]); ?></td>
        </tr>
        <?php } ?>
    </table>
 
    <p><a href="cadastro.php">Cadastrar novo contato</a></p>
</body>
</html>