<?php
include_once "../../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
} else {
    header("Location: ../../Login/");
}

$query = "SELECT nomeUser, fotoUser, tipoUser FROM user WHERE emailUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $nome = $row["nomeUser"];
        $foto = $row["fotoUser"];
        $tipo = $row["tipoUser"];
    }
}

?>

<!DOCTYPE html>
<html>

<head>
    <link rel="icon" type="image/x-icon" href="../../Style/Images/logoApp.jpg">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="../../Style/style.css">
    <script src="../../Style/javaScript.js"></script>
    <title>Postar</title>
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

                if (isset($_SESSION["email"])) {
                    if ($foto == "") {
                        print "<li><img id=\"imgPerfilNav\" src=\"../../Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    } else {
                        print "<li><img id=\"imgPerfilNav\" src=\"../../../DadosUsers/ImagensPerfil/$foto\">
                            <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    }

                    print "<div id=\"dropdown\" class=\"dropOptions\">
                                <a href=\"../../Perfil/\">Perfil</a>
                                <a href=\"../../Pesquisa/\">Pesquisar</a>
                                <a href=\"../../\">Posts</a>
                                <a href=\"../../Vagas/\">Vagas</a>";

                    if ($tipo === "Empresa") {
                        print "<a href=\"../../Vagas/Anunciar/\">Anunciar vaga</a>";
                    }

                    print "<a href=\"../../Conexao/fecha.php\">Logout</a>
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
            <div style="margin-top: 150px;"></div>
        </div>
        <div class="row">
            <div id="principalSimples" class="offset-4 col-lg-offset-4 col-lg-4 col-md-4">
                <form method="post" action="postar.php" enctype="multipart/form-data">
                    <textarea name="texto" rows="5" cols="25" placeholder="Digite o texto da postagem:"></textarea>
                    <br>
                    <br>
                    <label>Adicione a imagem do post:</label>
                    <br>
                    <input name="foto" type="file">
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Postar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>