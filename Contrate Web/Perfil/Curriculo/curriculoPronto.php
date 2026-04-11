<?php
$nome = $_POST["nome"];
$idade = $_POST["idade"];
$email = $_POST["email"];
$estado = $_POST["estado"];
$cidade = $_POST["cidade"];
$bairro = $_POST["bairro"];
$telefone = $_POST["telefone"];
$nacionalidade = $_POST["nacionalidade"];
$objetivo = $_POST["objetivo"];
$escolaridade = $_POST["escolaridade"];
$conhecimentos = $_POST["conhecimentos"];
$cnh = $_POST["cnh"];
$curso = $_POST["curso"];
$numTrab = $_POST["numTrabalho"];

if (isset($_POST["selecionaCNH"])) {
    $selectCnh = $_POST["selecionaCNH"];
} else {
    $selectCnh = "Não existe";
}

if ($selectCnh === "Não" || $selectCnh === "Não existe") {
    $cnh = "Não possuo carteira.";
}



?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <link rel="icon" type="image/x-icon" href="../../Style/Images/logoApp.jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../../Style/style.css">
    <script src="../../Style/javaScript.js"></script>
    <title>Download do currículo</title>
</head>

<body id="bodyImpressao">
    <h2 class="negrito"><?php print $nome; ?></h2>
    <hr style="background-color: rgb(0,0,0); height: 5px;">
    <h4 class="dadosPessoais"><?php print "$estado - $cidade - $bairro"; ?></h4>
    <h4 class="dadosPessoais"><span class="negrito">Telefone: </span><?php print $telefone; ?></h4>
    <h4 class="dadosPessoais"><span class="negrito">E-mail: </span><?php print $email; ?></h4>
    <h4 class="dadosPessoais"><?php print "$nacionalidade - $idade"; ?></h4>
    <hr style="background-color: rgb(0,0,0); height: 5px;">
    <h2 class="negrito titulo">Objetivo:</h2>
    <br>
    <br>
    <h4 class="texto"><?php print $objetivo; ?></h4>
    <br>
    <br>
    <br>
    <br>
    <h2 class="negrito titulo">Formação:</h2>
    <br>
    <br>
    <h4 class="texto"><?php print $escolaridade; ?></h4>
    <br>
    <br>
    <br>
    <br>
    <h2 class="negrito titulo">Conhecimentos:</h2>
    <br>
    <br>
    <h4 class="texto"><?php print $conhecimentos; ?></h4>
    <br>
    <br>
    <br>
    <br>
    <h2 class="titulo"><span class="negrito">CNH:</span><?php print $cnh; ?></h2>
    <br>
    <br>
    <br>
    <br>
    <h2 class="negrito titulo">Cursos:</h2>
    <br>
    <br>
    <h4 class="texto"><?php print $curso; ?></h4>
    <br>
    <br>
    <?php
    if($numTrab != 0){
        print "<h2 class=\"negrito titulo\">Trabalhos anteriores:</h2>
                <br>
                <br>";
    } 
        switch ($numTrab) {
            case 1:
                $empresa1 = $_POST["empresa1"];
                $cargo1 = $_POST["cargo1"];

                print "<h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa1<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo1<h4>";
                break;
            case 2:
                $empresa1 = $_POST["empresa1"];
                $cargo1 = $_POST["cargo1"];
                $empresa2 = $_POST["empresa2"];
                $cargo2 = $_POST["cargo2"];

                print "<h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa1<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo1<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa2<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo2<h4>";
                break;
            case 3:
                $empresa1 = $_POST["empresa1"];
                $cargo1 = $_POST["cargo1"];
                $empresa2 = $_POST["empresa2"];
                $cargo2 = $_POST["cargo2"];
                $empresa3 = $_POST["empresa3"];
                $cargo3 = $_POST["cargo3"];

                print "<h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa1<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo1<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa2<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo2<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa3<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo3<h4>";
                break;
            case 4:
                $empresa1 = $_POST["empresa1"];
                $cargo1 = $_POST["cargo1"];
                $empresa2 = $_POST["empresa2"];
                $cargo2 = $_POST["cargo2"];
                $empresa3 = $_POST["empresa3"];
                $cargo3 = $_POST["cargo3"];
                $empresa4 = $_POST["empresa4"];
                $cargo4 = $_POST["cargo4"];

                print "<h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa1<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo1<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa2<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo2<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa3<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo3<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa4<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo4<h4>";
                break;
            case 5:
                $empresa1 = $_POST["empresa1"];
                $cargo1 = $_POST["cargo1"];
                $empresa2 = $_POST["empresa2"];
                $cargo2 = $_POST["cargo2"];
                $empresa3 = $_POST["empresa3"];
                $cargo3 = $_POST["cargo3"];
                $empresa4 = $_POST["empresa4"];
                $cargo4 = $_POST["cargo4"];
                $empresa5 = $_POST["empresa5"];
                $cargo5 = $_POST["cargo5"];

                print "<h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa1<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo1<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa2<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo2<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa3<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo3<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa4<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo4<h4>
                        <br>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Empresa: </span>$empresa5<h4>
                        <br>
                        <h4 class=\"titulo\"><span class=\"negrito\">Cargo: </span>$cargo5<h4>";
                break;
        }
    ?>
    <br>
    <br>
    <button id="btnImprimir" onclick="window.print();">Baixar currículo</button>
</body>

</html>