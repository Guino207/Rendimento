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


    <?php
            if (isset($mc)) {
                if($mc < 100000):
                    echo '<p>Não faz parte da tabela do IRT</p>';

                elseif($mc == 100000):
                    echo '<p>Faz parte da primeira escala</p>';
                    $irt = 0;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 150000):
                    echo "<p>Faz parte da segunda escala</p>";
                    $irt = 10 + ($mc - 100001) * 0.13;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 200000):
                    echo "<p>Faz parte da terceira escala</p>";
                    $irt = 12500 + ($mc - 150001) * 0.16;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 300000):
                    echo "<p>Faz parte da quarta escala</p>";
                    $irt = 31250 + ($mc - 200001) * 0.18;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 500000):
                    echo "<p>Faz parte da quinta escala</p>";
                    $irt = 49259 + ($mc - 300001) * 0.19;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 1000000):
                    echo "<p>Faz parte da sexta escala</p>";
                    $irt = 87250 + ($mc - 500001) * 0.20;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 1500000):
                    echo "<p>Faz parte da sétima escala</p>";
                    $irt = 187249 + ($mc - 1000001) * 0.21;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 2000000):
                    echo "<p>Faz parte da oitava escala</p>";
                    $irt = 292249 + ($mc - 1500001) * 0.22;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 2500000):
                    echo "<p>Faz parte da nona escala</p>";
                    $irt = 402249 + ($mc - 2000001) * 0.23;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 5000000):
                    echo "<p>Faz parte da décima escala</p>";
                    $irt = 517249 + ($mc - 2500001) * 0.24;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                elseif($mc <= 10000000):
                    echo "<p>Faz parte da décima primeira escala</p>";
                    $irt = 1117249 + ($mc - 5000001) * 0.245;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                else:
                    echo "<p>Faz parte da décima segunda escala</p>";
                    $irt = 2342248 + ($mc - 10000001) * 0.25;
                    echo '<p>O IRT é de ' . $irt . '</p>';

                endif;
            }
            ?>
   
</body>
</html>