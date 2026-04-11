<?php
session_start();

if (isset($_SESSION["email"])) {
    $userEmail = $_SESSION["email"];
    $tipoUser = "";
} else {
    $tipoUser = "Visitante";
}

include_once "../../Conexao/db.php";

$email = $_GET["email"];

$query = "SELECT * FROM user WHERE emailUser = ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $id = $row["idUser"];
        $nome = $row["nomeUser"];
        $tipo = $row["tipoUser"];
        $estado = $row["estadoUser"];
        $cidade = $row["cidadeUser"];
        $bairro = $row["bairroUser"];
        $foto = $row["fotoUser"];
        $bio = $row["bioUser"];

        if ($tipo != "Empresa") {
            $data = $row["dataUser"];
            $experiencia = $row["experienciaUser"];

            //2000-00-00
            $dia = substr($data, 8, 2);
            $mes = substr($data, 5, 2);
            $ano = substr($data, 0, 4);

            $data = $dia . "/" . $mes . "/" . $ano;
        }
    }
}

switch ($tipo) {
    case "Colaborador":
        $query1 = "SELECT * FROM colaborador WHERE idUserColaborador = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $id);

        if ($stm1->execute()) {
            while ($row = $stm1->fetch()) {
                $area = $row["areaColaborador"];
                $procurando = $row["procurandoColaborador"];
            }
        }

        //Cortando o procurando
        $arrayProcu = explode("/", $procurando);
        break;

    case "Empresa":
        $query1 = "SELECT * FROM empresa WHERE idUserEmpresa  = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $id);

        if ($stm1->execute()) {
            while ($row = $stm1->fetch()) {
                $trabalho = $row["trabalhoEmpresa"];
                $estagio = $row["estagioEmpresa"];
                $telefone = $row["telefoneEmpresa"];
                $avaliacao = $row["avaliacaoEmpresa"];
            }
        }

        //(00) 90000-0000
        $ddd = substr($telefone, 1, 2);
        $num1 = substr($telefone, 5, 5);
        $num2 = substr($telefone, 11, 4);

        $numZap = "55" . $ddd . $num1 . $num2;
        break;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="../../Style/Images/logoApp.jpg">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="../../Style/style.css">
    <script src="../../Style/javaScript.js"></script>
    <title>Perfil de <?php print $nome; ?></title>
</head>

<body>

    <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul>
                <li><img id="logo" src="../../Style/Images/logoCA.png"></li>
                <li>
                    <h4>Contrate Aqui</h4>
                </li>
                <li>
                    <br>
                    <a href="../../">
                        <button type="button" class="btn btn-outline-light">Voltar</button>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div id="principalSimples" class="offset-3 col-lg-offset-6 col-lg-6 col-md-6">
                <?php
                if ($foto == "") {
                    print "<img id=\"imgPerfil\" src=\"../../Style/Images/Sem-foto.jpeg\">";
                } else {
                    print "<img id=\"imgPerfil\" src=\"../../../DadosUsers/ImagensPerfil/$foto\">";
                }

                ?>
                <h2><?php print $nome; ?></h2>
                <br>
                <br>
                <h6><span style="font-size: 20px;">E-mail: </span> <?php print $email; ?></h6>
                <hr>
                <br>
                <h6><?php print print "Se localiza no estado $estado, em $cidade, no bairro $bairro"; ?></h6>
                <hr>
                <br>
                <br>
                <h6><?php print $bio; ?></h6>
                <hr>
                <br>
                <?php

                switch ($tipo) {
                    case "Colaborador":
                        print "<h6><span style=\"font-size: 20px;\">Nascido em:</span> $data</h6>
                                <h6>Possui $experiencia anos de experiência</h6>
                                <hr>
                                <br>
                                <br>
                                <h6><span style=\"font-size: 20px;\">Atua na área de:</span> $area</h6>
                                <h6>Atualmente está procurando vagas relacionadas a: ";

                        foreach ($arrayProcu as $array => $valor) {
                            if ($valor != "") {
                                print "<br>$valor";
                            }
                        }
                        print "</h6>";
                        break;

                    case "Empresa":
                        print "<h6><span style=\"font-size: 20px;\">Trabalho(s) ofertado(s):</span> $trabalho</h6>
                                <h6><span style=\"font-size: 20px;\">Nota:</span> $avaliacao</h6>
                                <br>";

                        if ($estagio == "Sim") {
                            print "<h6>Oferece vagas para estagiários</h6>
                            <br>";
                        } else {
                            print "<h6>Não oferece vagas para estagiários</h6>
                            <br>";
                        }

                        if ($tipoUser !== "Visitante") {
                            switch (substr($avaliacao, 0, 1)) {
                                case 0:
                                    for ($cont = 1; $cont <= 5; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                            <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela-opaca.png\">
                                        </a>";
                                    }
                                    break;

                                case 1:
                                    print "<a href=\"avaliar.php/?nota=1&empresa=$id\">
                                                <img id=\"estrela1\" class=\"estrelaNota\" src=\"../../Style/Images/estrela.png\">
                                            </a>";

                                    for ($cont = 2; $cont <= 5; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                            <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela-opaca.png\">
                                        </a>";
                                    }
                                    break;

                                case 2:
                                    for ($cont = 1; $cont <= 2; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                                    <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela.png\">
                                                </a>";
                                    }

                                    for ($cont = 3; $cont <= 5; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                            <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela-opaca.png\">
                                        </a>";
                                    }
                                    break;

                                case 3:
                                    for ($cont = 1; $cont <= 3; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                                    <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela.png\">
                                                </a>";
                                    }

                                    for ($cont = 4; $cont <= 5; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                            <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela-opaca.png\">
                                        </a>";
                                    }
                                    break;
                                case 4:
                                    for ($cont = 1; $cont <= 4; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                                    <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela.png\">
                                                </a>";
                                    }

                                    print "<a href=\"avaliar.php/?nota=5&empresa=$id\">
                                                <img id=\"estrela5\" class=\"estrelaNota\" src=\"../../Style/Images/estrela-opaca.png\">
                                            </a>";
                                    break;
                                case 5:
                                    for ($cont = 1; $cont <= 5; $cont++) {
                                        print "<a href=\"avaliar.php/?nota=$cont&empresa=$id\">
                                            <img id=\"estrela$cont\" class=\"estrelaNota\" src=\"../../Style/Images/estrela.png\">
                                        </a>";
                                    }
                                    break;
                            }
                        }

                        print "<br>
                        <small>Clique no ícone para acessar o WhatsApp --&gt;&gt;</small>
                                <a href=\"https://wa.me/$numZap\" target=\"_blank\">
                                    <img id=\"logoZap\" src=\"../../Style/Images/logoWhatsapp.png\">
                                </a>
                                <br>";


                        break;
                }
                ?>
            </div>
        </div>
        <div class="row">
            <div id="postPrincipal" class="offset-3 col-lg-offset-6 col-lg-6 col-md-6">
                <hr style="color:rgb(0,0,0); height:10px;">
                <h4>Publicações de <?php print $nome; ?>:</h4>
                <hr style="color:rgb(0,0,0); height:10px;">
                <?php
                $query2 = "SELECT * FROM posts WHERE idUserPost LIKE ? AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
                $stm2 = $connection->prepare($query2);
                $stm2->bindParam(1, $id);

                $stm2->execute();

                while ($row = $stm2->fetch()) {
                    $idPost = $row["idPost"];
                    $data = $row["dataPost"];
                    $texto = $row["textoPost"];
                    $numInteressado = $row["numInteressadoPost"];
                    $nomeInteressado = $row["nomeInteressadoPost"];
                    $imagemPost = $row["imagemPost"];
                    $finalizadoPost = $row["finalizadoPost"];

                    // 2000-00-00 hh:mm:ss
                    $dia = substr($data, 8, 2);
                    $mes = substr($data, 5, 2);
                    $ano = substr($data, 0, 4);

                    $hora = substr($data, 11, 8);

                    $data = $dia . "/" . $mes . "/" . $ano . " às " . $hora;

                    if ($tipoUser !== "Visitante") {
                        //verfica se a pessoa ja curtiu o post
                        $interessado = strpos($nomeInteressado, $userEmail);
                    }

                    print "<div class=\"posts\">
                                <div class=\"postsCorpo\">
                                    <div class=\"fotoPosts\">";

                    if ($foto == "") {
                        print "<img src=\"../../Style/Images/Sem-foto.jpeg\">
                                            </div>";
                    } else {
                        print "<img src=\"../../../DadosUsers/ImagensPerfil/$foto\">
                                            </div>";
                    }

                    print "<div class=\"nomePosts\">
                            <p>$email postou em $data</p>
                            </div>
                        </div>";

                    if ($finalizadoPost === "Sim") {
                        print "<small>Este post já foi concluído!</small>
                                <br>";
                    }

                    if ($imagemPost != "") {

                        print "<img src=\"../../../DadosUsers/ImagensPost/$imagemPost\">
                                <br>
                                <br>";
                    }
                    print "<h6>$texto</h6>
                                <hr style=\"height: 5px; background-color: black;\">
                                <small>Total de interessados: $numInteressado</small>";

                    if ($tipoUser !== "Visitante") {
                        if ($interessado === false) {
                            print "<a href=\"../Interessado/index.php/?idAlvo=$id&acao=0&idPost=$idPost&emailUser=$userEmail\">
                                            <button type=\"button\" class=\"btnPosts btn btn-outline-secondary\">Interessado</button>
                                            </a>";
                        } else {
                            print "<a href=\"../Interessado/index.php/?idAlvo=$id&acao=1&idPost=$idPost&emailUser=$userEmail\">
                                        <button type=\"button\" class=\"btnPosts btn btn-outline-secondary\">Não estou interessado</button>
                                    </a>";
                        }
                    }
                    print "<br>
                                <br>
                                <hr style=\"height: 10px; background-color: black;\">
                            </div>
                            <hr style=\"height: 15px; background-color: grey;\">";
                }
                ?>
            </div>
        </div>
    </div>

</body>

</html>