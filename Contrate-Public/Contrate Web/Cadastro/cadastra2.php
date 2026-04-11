<?php
$nome = $_POST["nome"];
$estado = $_POST["estado"];
$bairro = $_POST["bairro"];

if (isset($_POST["cidade"])) {
    $cidade = $_POST["cidade"];
}
switch ($estado) {
    case 1:
        $estado = "AC";
        break;

    case 2:
        $estado = "AL";
        break;

    case 3:
        $estado = "AM";
        break;

    case 4:
        $estado = "AP";
        break;

    case 5:
        $estado = "BA";
        break;

    case 6:
        $estado = "CE";
        break;

    case 7:
        $estado = "DF";
        break;

    case 8:
        $estado = "ES";
        break;

    case 9:
        $estado = "GO";
        break;

    case 10:
        $estado = "MA";
        break;

    case 11:
        $estado = "MG";
        break;

    case 12:
        $estado = "MS";
        break;

    case 13:
        $estado = "MT";
        break;

    case 14:
        $estado = "PA";
        break;

    case 15:
        $estado = "PB";
        break;

    case 16:
        $estado = "PE";
        break;

    case 17:
        $estado = "PI";
        break;

    case 18:
        $estado = "PR";
        break;

    case 19:
        $estado = "RJ";
        break;

    case 20:
        $estado = "RN";
        break;

    case 21:
        $estado = "RO";
        break;

    case 22:
        $estado = "RR";
        break;

    case 23:
        $estado = "RS";
        break;

    case 24:
        $estado = "SC";
        break;

    case 25:
        $estado = "SP";
        break;

    case 26:
        $estado = "SE";
        break;

    case 27:
        $estado = "TO";
        break;

    default:
        $estado = "";
        $cidade = "";
        break;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="../Style/Images/logoApp.jpg">
    <title>Cadastro</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../Style/style.css">
    <script src="../Style/javaScript.js"></script>
</head>

<body>
    <nav id="nav" class="navbar navbar-expand navbar-light bg-dark">
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul>
                <li><img id="logo" src="../Style/Images/logoCA.png"></li>
                <li>
                    <h4>Contrate Aqui</h4>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div style="margin-top: 100px;"></div>
        </div>
        <div class="row">
            <h1>O tipo de cadastro interfere nos próximos dados!</h1>
        </div>
        <div class="row">
            <div id="cad" class="offset-lg-4 offset-md-4 col-lg-3 col-md-3 col-sm-12 col-xs-12">
                <form method="post" action="cadastra3.php">
                    <input type="hidden" name="nome" value="<?php print $nome; ?>">
                    <input type="hidden" name="estado" value="<?php print $estado; ?>">
                    <input type="hidden" name="cidade" value="<?php print $cidade; ?>">
                    <input type="hidden" name="bairro" value="<?php print $bairro; ?>">
                    <label>Selecione o tipo da sua conta:</label>
                    <br>
                    <select id="tipo" name="tipo" onchange="revelaCadastro()">
                        <option>Empresa</option>
                        <option>Colaborador</option>
                    </select>
                    <br>
                    <hr style="height: 4px; background-color: grey;">
                    <br>
                    <div id="escondeCadastro" hidden="true">
                        <h5>Selecione uma ou mais opções abaixo:</h5>
                        <label for="check1">Procurando Emprego --></label>
                        <input id="check1" type="checkbox" name="emprego" value="Emprego">
                        <br>
                        <label for="check2">Procurando Estágio --></label>
                        <input id="check2" type="checkbox" name="estagio" value="Estágio">
                        <br>
                        <label for="check3">Programa Jovem Aprendiz --></label>
                        <input id="check3" type="checkbox" name="jAprendiz" value="Jovem Aprendiz">
                        <br>
                        <label for="check4">Trainee --></label>
                        <input id="check4" type="checkbox" name="trainee" value="Trainee">
                    </div>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-outline-primary">Próxima página</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>