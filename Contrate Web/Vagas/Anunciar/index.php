<?php
include_once "../../Conexao/db.php";
session_start();

$url = "Location: ../../index.php";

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

        if ($tipo === "Colaborador") {
            header($url);
        }
    } else {
        print "<h1>Erro no servidor</h1>
            <p>Pedimos desculpas pelo inconveniente!</p>";
    }
} else {
    header($url);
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
    <title>Anuncie!</title>
</head>

<body>
    <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul>
                <li><img id="logo" src="../../Style/Images/logoCA.png"></li>
                <li>
                    <h4>Contrate Aqui</h4>
                </li>
                <?php

                print "<li><div class=\"dropdownInte\">";
                if ($foto == "") {
                    print "<li><img id=\"imgPerfilNav\" src=\"../../Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                } else {
                    print "<li><img id=\"imgPerfilNav\" src=\"../../../DadosUsers/ImagensPerfil/$foto\">
                            <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                }

                print "<div id=\"dropdown\" class=\"dropOptions\">
                                    <a href=\"../../Posts/Postar/\">Fazer postagem</a>
                                    <a href=\"../../Perfil/\">Perfil</a>
                                    <a href=\"../../Pesquisa/\">Pesquisar</a>
                                    <a href=\"../../\">Posts</a>
                                    <a href=\"../\">Vagas</a>
                                    <a href=\"../../Conexao/fecha.php\">Logout</a>
                                </div>
                            </li>
                        </div>
                    </li>";
                ?>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div id="anunciar" class="offset-3 col-lg-6 col-md-6 col-6">
                <form method="post" action="publicar.php">
                    <h4>Coloque o nome da vaga, quantidade disponível, descrição breve e os requisitos:</h4>
                    <small>* indica campo obrigatório!</small>
                    <br>
                    <small>*</small>
                    <input type="text" name="vaga" placeholder="Nome da vaga:">
                    <small>*</small>
                    <input type="number" name="numero" placeholder="Quantidade:">
                    <br>
                    <br>
                    <small>*</small>
                    <input type="text" name="descricao" placeholder="Faça uma breve descrição:">
                    <input type="text" name="requisito" placeholder="Se possuir, coloque os requisitos:">
                    <br>
                    <br>
                    <button type="submit" class="btn btn-outline-success">Publicar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>