<?php
if (isset($_GET['enviar'])) {
    $mc = $_GET['mc'];
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRT - Imposto sobre Rendimento de trabalho</title>
    <link rel="stylesheet" href="./assets/css/irt.css">
</head>
<body>

<div class="voltar">
<a href="irt.php">Voltar ao início</a>
</div>

   
    <div class="tudo">
        <div class="lado">
        <div class="form">
            <form action="" method="get">
                <h3 style="text-align:center;">Matéria Coletável</h3>
                <input type="number" name="mc" placeholder="Digite o valor da matéria coletável" required>
                <button type="submit" name="enviar">Enviar</button>
            </form>
        </div>

        <div class="resultado">
             <div class="back-button">
   <button type="submit" class="ver" onclick="loghout()">Ver tabela detalhada</button>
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
        </div>
    </div>

<div class="Terminar" id="mensagem">
      <div class="conteudo">
        <div class="">
            <table>
                <button class="fechar" onclick="closeForm()">X</button>
                <h3>Detalhes sobre a Tabela IRT</h3>
                <thead>
                    <tr>
                        <th>1 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>100000</td>
                        <td>0</td>
                        <td>0</td>
                        <td>0</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>2 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 100 001 até 150 000</td>
                        <td>0</td>
                        <td>13.0%</td>
                        <td>100 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>3 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 150 001 até 200 000</td>
                        <td>12 500</td>
                        <td>16.0%</td>
                        <td>150 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>4 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 200 001 até 300 000</td>
                        <td>31 250</td>
                        <td>18.0%</td>
                        <td>200 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>5 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 300 001 até 500 000</td>
                        <td>49 259</td>
                        <td>19.0%</td>
                        <td>300 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>6 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 500 001 até 1 000 000</td>
                        <td>87 250</td>
                        <td>20.0%</td>
                        <td>500 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>7 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 1 000 001 até 1 500 000</td>
                        <td>187 249</td>
                        <td>21.0%</td>
                        <td>1 000 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>8 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 1 500 001 até 2 000 000</td>
                        <td>292 249</td>
                        <td>22.0%</td>
                        <td>1 500 000</td>
                    </tr>
                </tbody>

             <thead>
                    <tr>
                        <th>9 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 2 000 001 até 2 500 000</td>
                        <td>402 249</td>
                        <td>23.0%</td>
                        <td>2 000 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>10 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 2 500 001 até 5 000 000</td>
                        <td>517 249</td>
                        <td>24.0%</td>
                        <td>2 500 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>11 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>De 5 000 001 até 10 000 000</td>
                        <td>1 117 249</td>
                        <td>24.5%</td>
                        <td>5 000 001</td>
                    </tr>
                </tbody>

                <thead>
                    <tr>
                        <th>12 - Escalão</th>
                        <th>Parcela Fixa</th>
                        <th>Excesso</th>
                        <th>Taxa</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Acima de 10 000 001</td>
                        <td>2 342 248</td>
                        <td>25.0%</td>
                        <td>10 000 001</td>
                    </tr>
                </tbody>

                <style>
                    .formulario p{
                        position:relative;
                        left:25%;
                    }
                    .formulario ul li{
                        list-style: none;
                    }
                </style>

                <div class="formulario">
                    <p>IRT = PF + (MC - EX) * tx</p>
                    <ul>
                        <li>PF = Parcela Fixa</li>
                        <li>MC = Matéria coletável</li>
                        <li>EX = Excesso</li>
                        <li>tx = taxa</li>
                    </ul>
                </div>

            </table>
        </div>
      </div>
    </div>


<script>
function loghout(){
    document.getElementById('mensagem').style.display = 'flex';
}
function closeForm(){
    document.getElementById('mensagem').style.display = 'none';
}
</script>
</body>
</html>