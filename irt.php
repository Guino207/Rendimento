<?php
if (isset($_GET['enviar'])) {
    $mc = $_GET['mc'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="voltar">
        <a href="irt.php">Voltar ao inicio</a>
    </div>

    <div class="tudo">
        <div class="form">
            <form action="" method="get">
                <h3 style="text-align: center;">Material Coletavel</h3>
                <input type="number" name="mc" placeholder="Digite o valor da materia coletavel" required>
                <button type="submit" name="enviar">Enviar</button>
            </form>
        </div>
    </div>
</body>
</html>