<?php
include_once "Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $query = "SELECT nomeUser, fotoUser, tipoUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $email);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $nome = $row["nomeUser"];
            $foto = $row["fotoUser"];
            $tipo = $row["tipoUser"];
        }
    } else {
        print "<h1>Erro no servidor</h1>
            <p>Pedimos desculpas pelo inconveniente!</p>";
    }
} else {
    $tipo = "Visitante";
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="Style/Images/logoApp.jpg">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="Style/style.css">
    <script src="Style/javaScript.js"></script>
    <title>Posts</title>
</head>

<body>
    <div class="container-fluid">

        <div class="row">
            <?php
                $localWeb = "Posts";
                include_once "Conexao/navbar.php";
            ?>
        </div>
        <div class="row">
            <div style="margin-top: 150px;"></div>
        </div>
        <div class="row">
            <div id="postPrincipal" class="offset-3 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <?php
                switch ($tipo) {
                    case "Colaborador":
                        $query1 = "SELECT * FROM posts WHERE publicoPost LIKE \"%Colaborador%\" AND finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
                        break;

                    case "Empresa":
                        $query1 = "SELECT * FROM posts WHERE publicoPost LIKE \"%Empresa%\" AND finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
                        break;

                    default:
                        $query1 = "SELECT * FROM posts WHERE finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
                        break;
                }

                $stm1 = $connection->prepare($query1);

                if ($tipo !== "Visitante") {
                    if ($stm1->execute()) {
                        while ($row = $stm1->fetch()) {
                            $idPost = $row["idPost"];
                            $idUser = $row["idUserPost"];
                            $data = $row["dataPost"];
                            $texto = $row["textoPost"];
                            $publico = $row["publicoPost"];
                            $numInteressado = $row["numInteressadoPost"];
                            $nomeInteressado = $row["nomeInteressadoPost"];
                            $imagemPost = $row["imagemPost"];

                            // 2000-00-00 hh:mm
                            $dia = substr($data, 8, 2);
                            $mes = substr($data, 5, 2);
                            $ano = substr($data, 0, 4);

                            $hora = substr($data, 11, 5);

                            $data = $dia . "/" . $mes . "/" . $ano . " às " . $hora;

                            //Aqui é a verificação se a pessoa ja "curtiu"
                            $interessado = strpos($nomeInteressado, $email);

                            $query2 = "SELECT fotoUser, tipoUser, emailUser FROM user WHERE idUser = ?;";
                            $stm2 = $connection->prepare($query2);
                            $stm2->bindParam(1, $idUser);

                            $stm2->execute();

                            while ($row = $stm2->fetch()) {
                                $fotoUserPost = $row["fotoUser"];
                                $tipoUserPost = $row["tipoUser"];
                                $emailPost = $row["emailUser"];
                            }

                            print "<div class=\"posts\">
                                    <div class=\"postsCorpo\">
                                        <div class=\"fotoPosts\">";

                            #Se a foto de perfil tá vazia
                            if ($fotoUserPost == "") {
                                print "<a href=\"Posts/VerPerfil/?email=$emailPost\">
                                            <img src=\"Style/Images/Sem-foto.jpeg\">
                                        </a>
                                    </div>";
                            } else {
                                print "<a href=\"Posts/VerPerfil/?email=$emailPost\">
                                            <img src=\"../DadosUsers/ImagensPerfil/$fotoUserPost\">
                                        </a>
                                    </div>";
                            }

                            print "<div class=\"nomePosts\">
                                        <p>$emailPost postou em $data</p>
                                        </div>
                                    </div>";

                            #Se a foto de post tá vazia
                            if ($imagemPost != "") {
                                print "<img src=\"../DadosUsers/ImagensPost/$imagemPost\">
                                <br>
                                <br>";
                            }

                            print "<h6>$texto</h6>
                            <hr style=\"height: 5px; background-color: black;\">
                            <small>Total de interessados: $numInteressado</small>";

                            #Se o user já curtiu o post
                            if ($interessado === false) {
                                print "<a href=\"Posts/Interessado/?acao=0&idPost=$idPost&emailUser=$email\">
                                            <button type=\"submit\" class=\"btnPosts btn btn-outline-dark\">Estou interessado</button>
                                        </a>";
                            } else {
                                print "<a href=\"Posts/Interessado/?acao=1&idPost=$idPost&emailUser=$email\">
                                            <button type=\"submit\" class=\"btnPosts btn btn-outline-dark\">Não estou interessado</button>
                                        </a>";
                            }

                            #Se o tipo do user que fez o post é empresa
                            if ($tipoUserPost === "Empresa") {
                                $query3 = "SELECT telefoneEmpresa FROM empresa WHERE idUserEmpresa = ?;";
                                $stm3 = $connection->prepare($query3);
                                $stm3->bindParam(1, $idUser);

                                $stm3->execute();

                                while ($row = $stm3->fetch()) {
                                    $telefoneUserPost = $row["telefoneEmpresa"];
                                }

                                //(00) 90000-0000
                                $ddd = substr($telefoneUserPost, 1, 2);
                                $num1 = substr($telefoneUserPost, 5, 5);
                                $num2 = substr($telefoneUserPost, 11, 4);

                                $numZap = "55" . $ddd . $num1 . $num2;

                                print "<a href=\"https://wa.me/$numZap\" target=\"_blank\">
                                        <img id=\"logoZap\" src=\"Style/Images/logoWhatsapp.png\">
                                    </a>";
                            }

                            print "<a href=\"Posts/VerPerfil/?email=$emailPost\">
                                <button type=\"button\" class=\"btnPosts btn btn-outline-secondary\">Ver perfil</button>
                            </a>
                            <br>
                            <hr style=\"height: 10px; background-color: black;\">
                        </div>
                        <hr style=\"height: 15px; background-color: grey;\">";
                        }
                    }
                } else {

                    if ($stm1->execute()) {
                        while ($row = $stm1->fetch()) {
                            $idPost = $row["idPost"];
                            $idUser = $row["idUserPost"];
                            $data = $row["dataPost"];
                            $texto = $row["textoPost"];
                            $numInteressado = $row["numInteressadoPost"];
                            $nomeInteressado = $row["nomeInteressadoPost"];
                            $imagemPost = $row["imagemPost"];

                            // 2000-00-00 hh:mm
                            $dia = substr($data, 8, 2);
                            $mes = substr($data, 5, 2);
                            $ano = substr($data, 0, 4);

                            $hora = substr($data, 11, 5);

                            $data = $dia . "/" . $mes . "/" . $ano . " às " . $hora;

                            $query2 = "SELECT emailUser, fotoUser, tipoUser FROM user WHERE idUser = ?;";
                            $stm2 = $connection->prepare($query2);
                            $stm2->bindParam(1, $idUser);

                            $stm2->execute();

                            while ($row = $stm2->fetch()) {
                                $emailPost = $row["emailUser"];
                                $fotoUserPost = $row["fotoUser"];
                                $tipoUserPost = $row["tipoUser"];
                            }

                            print "<div class=\"posts\">
                                    <div class=\"postsCorpo\">
                                        <div class=\"fotoPosts\">";

                            #Se a foto do user que fez o post tá vazia
                            if ($fotoUserPost == "") {
                                print "<a href=\"Posts/VerPerfil/?email=$emailPost\">
                                            <img src=\"Style/Images/Sem-foto.jpeg\">
                                        </a>
                                    </div>";
                            } else {
                                print "<a href=\"Posts/VerPerfil/?email=$emailPost\">
                                            <img src=\"../DadosUsers/ImagensPerfil/$fotoUserPost\">
                                        </a>
                                    </div>";
                            }

                            print "<div class=\"nomePosts\">
                                        <p>$emailPost postou em $data</p>
                                        </div>
                                    </div>";

                            #Se a imagem do post tá vazia
                            if ($imagemPost != "") {
                                print "<img src=\"../DadosUsers/ImagensPost/$imagemPost\">
                                <br>
                                <br>";
                            }

                            print "<h6>$texto</h6>
                            <hr style=\"height: 5px; background-color: black;\">
                            <small>Total de interessados: $numInteressado</small>";

                            #Se o tipo do user que fez o post é empresa
                            if ($tipoUserPost === "Empresa") {
                                $query3 = "SELECT telefoneEmpresa FROM empresa WHERE idUserEmpresa = ?;";
                                $stm3 = $connection->prepare($query3);
                                $stm3->bindParam(1, $idUser);

                                $stm3->execute();

                                while ($row = $stm3->fetch()) {
                                    $telefoneUserPost = $row["telefoneEmpresa"];
                                }

                                //(00) 90000-0000
                                $ddd = substr($telefoneUserPost, 1, 2);
                                $num1 = substr($telefoneUserPost, 5, 5);
                                $num2 = substr($telefoneUserPost, 11, 4);

                                $numZap = "55" . $ddd . $num1 . $num2;


                                print "<a href=\"https://wa.me/$numZap\" target=\"_blank\">
                                <img id=\"logoZap\" src=\"Style/Images/logoWhatsapp.png\">
                            </a>";
                            }

                            print "<br>
                            <hr style=\"height: 10px; background-color: black;\">
                        </div>
                        <hr style=\"height: 15px; background-color: grey;\">";
                        }
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>