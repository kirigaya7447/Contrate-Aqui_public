<?php
include_once "../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $query = "SELECT nomeUser, tipoUser, fotoUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $email);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $nome = $row["nomeUser"];
            $tipo = $row["tipoUser"];
            $foto = $row["fotoUser"];
        }
    } else {
        print "<h1>Erro no servidor</h1>
            <p>Pedimos desculpas pelo inconveniente!</p>";
    }
} else {
    $tipo = "Visitante";
}

if (isset($_GET["pesquisa"])) {
    $pesquisa = $_GET["pesquisa"];
    $pesquisando = "%" . $pesquisa . "%";
} else {
    $pesquisa = null;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="../Style/Images/logoApp.jpg">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="../Style/style.css">
    <script src="../Style/javaScript.js"></script>
    <title>Pesquisa</title>

</head>

<body>
    <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
        <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
            <ul>
                <li><img id="logo" src="../Style/Images/logoCA.png"></li>
                <li>
                    <h4>Contrate Aqui</h4>
                </li>
                <?php
                if ($tipo === "Visitante") {
                    print "<li 
                        <div>
                            <a class=\"btnsVisitante\" href=\"../Cadastro/\">
                                <button type=\"button\" class=\"btn btn-outline-primary\">Cadastrar no CA</button>
                            </a>
                            <a class=\"btnsVisitante\" href=\"../Login/\">
                                <button type=\"button\" class=\"btn btn-outline-primary\">Login</button>
                            </a>
                            <a class=\"btnsVisitante\" href=\"../\">
                                <button type=\"button\" class=\"btn btn-outline-primary\">Posts</button>
                            </a>
                        </div>
                    </li>";
                } else if (isset($_SESSION["email"])) {
                    print "<li><div class=\"dropdownInte\">";

                    if ($foto != "") {
                        print "<li><img id=\"imgPerfilNav\" src=\"../../DadosUsers/ImagensPerfil/$foto\">
                                <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    } else {
                        print "<li><img id=\"imgPerfilNav\" src=\"../Style/Images/Sem-foto.jpeg\">
                        <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    }

                    print "<div id=\"dropdown\" class=\"dropOptions\"> 
                        <a href=\"../Posts/Postar/\">Fazer postagem</a>
                                <a href=\"../Perfil/\">Perfil</a>
                                <a href=\"../\">Posts</a>
                                <a href=\"../Vagas/\">Vagas</a>";

                    if ($tipo === "Empresa") {
                        print "<a href=\"../Vagas/Anunciar/\">Anunciar vaga</a>";
                    }


                    print "<a href=\"../Conexao/fecha.php\">Logout</a>
                                </div>
                            </li>
                        </div>
                    </li>";
                }
                ?>
            </ul>
        </div>
    </nav>
    <div class="container-fluid">
        <div class="row">
            <div id="divPesquisa" class="offset-lg-2 offset-md-2 col-lg-8 col-md-8 col-sm col-xs">
                <form action="#" method="get">
                    <input class="form-control" placeholder="Digite o nome ou e-mail a ser buscado:" type="search" name="pesquisa" value="<?php print $pesquisa; ?>">
                    <br>
                    <button type="submit">Pesquisar</button>
                    <?php
                    if ($pesquisa != null) {
                        print "<a href=\"index.php?pesquisa= \"><button type=\"button\">Limpar</button></a>";
                    }
                    ?>
                </form>
                <br>

                <?php
                if ($pesquisa != null) {
                    $query1 = "SELECT nomeUser, emailUser, fotoUser FROM user WHERE nomeUser LIKE ? OR emailUser LIKE ?;";
                    $stm1 = $connection->prepare($query1);
                    $stm1->bindParam(1, $pesquisando);
                    $stm1->bindParam(2, $pesquisando);
                    if ($stm1->execute()) {
                        while ($row = $stm1->fetch()) {
                            $nomePesquisar = $row["nomeUser"];
                            $emailPesquisar = $row["emailUser"];
                            $fotoPesquisar = $row["fotoUser"];

                            print "<div class=\"linkPerfil\">";

                            if ($fotoPesquisar != "") {
                                print "<img class=\"fotoLinkPerfil\" src=\"../../DadosUsers/ImagensPerfil/$fotoPesquisar\">";
                            } else {
                                print "<img class=\"fotoLinkPerfil\" src=\"../Style/Images/Sem-foto.jpeg\">";
                            }

                            print "<a class=\"nomeLinkPerfil\" href=\"../Posts/VerPerfil/?email=$emailPesquisar\"><h5>$nomePesquisar</h5></a>
                                </div>";
                        }
                    }
                } else {
                    print "<h4>Insira um nome ou e-mail para iniciar a busca!</h4>";
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>