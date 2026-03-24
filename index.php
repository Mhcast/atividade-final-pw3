<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos Da Etec</title>

    
</head>
<body>

    <h1>Eventos Da Etec</h1>
    <a href="apiget.php">Ver eventos:</a>
<form action="apipost.php" method="POST">
    <input type="text" id="titulo" name="titulo" placeholder="Título"> 
    <input type="date" id="data" name="data" placeholder="Data">
    <input type="text" id="local" name="local" placeholder="Local">
    <button type="submit">Cadastrar</button>
</form>

</body>
</html>