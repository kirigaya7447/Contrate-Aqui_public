<?php
include_once "../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $emailUser = $_SESSION["email"];

    $query = "SELECT nomeUser, fotoUser, tipoUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $emailUser);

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
    <title>Vagas disponíveis</title>
</head>

<body>
    <nav id="nav" class="navbar navbar-expand-lg navbar-expand-md navbar-light bg-dark">
        <div class="collapse navbar-collapse">
            <ul>
                <li><img id="logo" src="../Style/Images/logoCA.png"></li>
                <li>
                    <h4>Contrate Aqui</h4>
                </li>
                <?php
                if ($tipo === "Visitante") {
                    print "<li 
                            <div>
                                <a class=\"btnsVisitante\" href=\"../Cadastro/index.html\">
                                    <button type=\"button\" class=\"btn btn-outline-primary\">Cadastrar no CA</button>
                                </a>
                                <a class=\"btnsVisitante\" href=\"../Login/index.php\">
                                    <button type=\"button\" class=\"btn btn-outline-primary\">Login</button>
                                </a>
                                <a class=\"btnsVisitante\" href=\"../index.php\">
                                    <button type=\"button\" class=\"btn btn-outline-primary\">Posts</button>
                                </a>
                            </div>
                        </li>";
                }

                if (isset($_SESSION["email"])) {

                    print "<li><div class=\"dropdownInte\">";
                    if ($foto == "") {
                        print "<li><img id=\"imgPerfilNav\" src=\"../Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    } else {
                        print "<li><img id=\"imgPerfilNav\" src=\"../../DadosUsers/ImagensPerfil/$foto\">
                            <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    }

                    print "<div id=\"dropdown\" class=\"dropOptions\">
                                <a href=\"../Posts/Postar/\">Fazer postagem</a>
                                <a href=\"../Perfil/\">Perfil</a>
                                <a href=\"../Pesquisa/\">Pesquisar</a>
                                <a href=\"../\">Posts</a>";

                    if ($tipo === "Empresa") {
                        print "<a href=\"Anunciar/index.php\">Anunciar vaga</a>";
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
            <div id="vagas" class="offset-lg-2 offset-md-2 col-lg-8 col-md-8">
                <form action="#" method="get">
                    <br>
                    <h4>Aqui estão todas as vagas disponíveis atualmente:</h4>
                    <input id="pesquisa" type="search" name="pesquisa" placeholder="Pesquise por uma vaga ou empresa:" value="<?php print $pesquisa; ?>">
                    <br>
                    <br>
                    <button type="submit">Pesquisar</button>
                    <?php
                    if ($pesquisa != null) {
                        print "<a href=\"index.php?pesquisa= \">
                                <button type=\"button\">Limpar</button>
                        </a>";
                    }
                    ?>
                </form>
                <br>
                <table>
                    <tr>
                        <th>Empresa:</th>
                        <th>Vaga ofertada:</th>
                        <th>Número de vagas:</th>
                        <th>Perfil:</th>
                        <th>Interessado?</th>
                        <th>Descrição:</th>
                        <th>Requisitos:</th>
                    </tr>
                    <?php
                    if ($pesquisa != null) {
                        $query1 = "SELECT vagas.idVagas, vagas.idEmpresaVagas, vagas.ofertasVagas, 
                    vagas.descricaoVagas, vagas.requisicaoVagas, vagas.numVagas, 
                    vagas.interessadosVagas, user.nomeUser, user.emailUser, empresa.telefoneEmpresa FROM 
                    vagas INNER JOIN empresa ON vagas.idEmpresaVagas = empresa.idUserEmpresa INNER JOIN 
                    user ON vagas.idEmpresaVagas = user.idUser WHERE vagas.ofertasVagas LIKE ? OR 
                    user.nomeUser LIKE ? OR vagas.numVagas = ? ORDER BY user.nomeUser ASC;";
                        $stm1 = $connection->prepare($query1);
                        $stm1->bindParam(1, $pesquisando);
                        $stm1->bindParam(2, $pesquisando);
                        $stm1->bindParam(3, $pesquisa);
                    } else {
                        $query1 = "SELECT vagas.idVagas, vagas.idEmpresaVagas, vagas.ofertasVagas, 
                    vagas.descricaoVagas, vagas.requisicaoVagas, vagas.numVagas, 
                    vagas.interessadosVagas,user.nomeUser, user.emailUser, empresa.telefoneEmpresa FROM 
                    vagas INNER JOIN empresa ON vagas.idEmpresaVagas = empresa.idUserEmpresa INNER JOIN user 
                    ON vagas.idEmpresaVagas = user.idUser ORDER BY user.nomeUser ASC;";
                        $stm1 = $connection->prepare($query1);
                    }

                    if ($stm1->execute()) {
                        while ($row = $stm1->fetch()) {
                            $idVaga = $row["idVagas"];
                            $idEmp = $row["idEmpresaVagas"];
                            $oferta = $row["ofertasVagas"];
                            $descricao = $row["descricaoVagas"];
                            $requisito = $row["requisicaoVagas"];
                            $num = $row["numVagas"];
                            $interessado = $row["interessadosVagas"];
                            $nome = $row["nomeUser"];
                            $emailEmp = $row["emailUser"];
                            $telefone = $row["telefoneEmpresa"];

                            print "<tr>
                            <th>$nome</th>
                            <th>$oferta</th>
                            <th>$num</th>
                            <th>
                            <a href=\"../Posts/VerPerfil/index.php/?email=$emailEmp\">Clique aqui</a>
                            </th>";

                            if ($tipo === "Visitante") {
                                print "<th>
                                        <a href=\"../Login/index.php\">Estou interessado</a>        
                                        </th>";
                            } else {
                                $interessadoSN = strpos($interessado, $emailUser);
                                print "<th>";

                                if ($interessadoSN !== false) {
                                    print "<a href=\"Interessado/index.php/?email=$emailUser&idVaga=$idVaga\">Não estou interessado</a>";
                                } else {
                                    print "<a href=\"Interessado/index.php/?email=$emailUser&idVaga=$idVaga\">Estou interessado</a>";
                                }
                                print "</th>";
                            }

                            print "<th class=\"descricaoTable\">$descricao</th>
                                <th class=\"requisicaoTable\">$requisito</th>
                                </tr>";
                        }
                    }
                    ?>
                </table>
            </div>
        </div>
    </div>
</body>

</html>