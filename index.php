<!DOCTYPE html>
<html>
<head>
    <title>Formulário</title>
</head>
<body>

<h1>Cadastro de Usuário</h1>

<form action="resultado.php" method="post">
    <!-- Campo para o Nome -->
    <label for="nome">Nome:</label><br>
    <input type="text" id="nome" name="nome" required><br><br>

    <!-- Campo para a Idade -->
    <label for="idade">Idade:</label><br>
    <input type="number" id="idade" name="idade" min="0" required><br><br>

    <!-- Campo para a Nota -->
    <label for="idade">Nota:</label><br>
    <input type="number" id="nota" name="nota" min="0" required><br><br>

    <!-- Botão de Envio -->
    <input type="submit" value="Enviar Dados">
</form>

</body>
</html>