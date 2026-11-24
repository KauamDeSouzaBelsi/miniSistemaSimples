<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de usuario Cadastrados</title>
</head>
<body>
    <h1>Lista de Usuários Cadastrados</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
        </tr>
        <?php foreach ($usuarios as $usuario): ?>
        <tr>
            <td><?php $usuario['id']; ?></td>
            <td><?php htmlspecialchars($usuario['nome']); ?></td>
            <td><?php htmlspecialchars($usuario['email']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>