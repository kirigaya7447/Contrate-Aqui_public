<?php
include_once "../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
} else {
    header("Location: ../Login/");
}

$query = "SELECT * FROM user WHERE emailUser LIKE \"$email\"";
$stm = $connection->prepare($query);
if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        //$ = $row[""];
        $id = $row["idUser"];
        $nome = $row["nomeUser"];
        $tipo = $row["tipoUser"];
        $estado = $row["estadoUser"];
        $cidade = $row["cidadeUser"];
        $bairro = $row["bairroUser"];
        $data = $row["dataUser"];
        $experiencia = $row["experienciaUser"];
        $foto = $row["fotoUser"];
        $bio = $row["bioUser"];
    }
}

switch ($tipo) {
    case "Colaborador":
        $query1 = "SELECT * FROM colaborador WHERE idUserColaborador LIKE ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $id);
        if ($stm1->execute()) {
            while ($row = $stm1->fetch()) {
                $area = $row["areaColaborador"];
                $procura = $row["procurandoColaborador"];

                //corta procurando
                $arrayProcu = explode("/", $procura);
            }
        }
        break;

    case "Empresa":
        $query1 = "SELECT * FROM empresa WHERE idUserEmpresa LIKE ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $id);
        if ($stm1->execute()) {
            while ($row = $stm1->fetch()) {
                $cnpj = $row["cnpjEmpresa"];
                $telefone = $row["telefoneEmpresa"];
                $trabalho = $row["trabalhoEmpresa"];
                $estagio = $row["estagioEmpresa"];
                $avaliacao = $row["avaliacaoEmpresa"];
            }
        }
        break;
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
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <script src="../Style/javaScript.js"></script>
    <title>Perfil</title>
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
                print "<li><div class=\"dropdownInte\">";

                if (isset($_SESSION["email"])) {
                    if ($foto == "") {
                        print "<li><img id=\"imgPerfilNav\" src=\"../Style/Images/Sem-foto.jpeg\">
                                    <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    } else {
                        print "<li><img id=\"imgPerfilNav\" src=\"../../DadosUsers/ImagensPerfil/$foto\">
                            <button id=\"btnDrop\" type=\"button\" onclick=\"caminhar()\">$nome</button>";
                    }

                    print "<div id=\"dropdown\" class=\"dropOptions\">
                                <a href=\"../Posts/Postar/\">Fazer postagem</a>
                                <a href=\"../Pesquisa/\">Pesquisar</a>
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
            <div style="margin-top: 150px;"></div>
        </div>
        <div class="row">
            <div id="dados" class="offset-lg-4 offset-md-4 offset-sm-2 offset-xs-2 col-lg-4 col-md-4 col-sm-8 col-xs-8">
                <form method="post" action="alterar.php">
                    <h3>Aqui você pode editar os seus dados, alterando o que for necessário!</h3>
                    <?php
                    if ($foto == "") {
                        print "<img id=\"imgPerfil\" src=\"../Style/Images/Sem-foto.jpeg\">";
                    } else {
                        print "<img id=\"imgPerfil\" src=\"../../DadosUsers/ImagensPerfil/$foto\">";
                    }
                    ?>

                    <input type="hidden" name="id" value="<?php print $id; ?>">
                    <input type="hidden" name="tipo" value="<?php print $tipo; ?>">
                    <h2>Nome:</h2>
                    <input type="text" name="nome" value="<?php print $nome; ?>">
                    <br>
                    <br>
                    <h6>Bio:</h6>
                    <textarea rows="5" cols="25" name="bio"><?php print $bio; ?></textarea>
                    <br>
                    <br>
                    <hr style="color:white; height:10px;">
                    <h6>Estado:</h6>
                    <select name="estado" id="estado" onchange="selecionaCidade(this.value)">
                        <option value="1">AC</option>
                        <option value="2">AL</option>
                        <option value="3">AM</option>
                        <option value="4">AP</option>
                        <option value="5">BA</option>
                        <option value="6">CE</option>
                        <option value="7">DF</option>
                        <option value="8">ES</option>
                        <option value="9">GO</option>
                        <option value="10">MA</option>
                        <option value="11">MG</option>
                        <option value="12">MS</option>
                        <option value="13">MT</option>
                        <option value="14">PA</option>
                        <option value="15">PB</option>
                        <option value="16">PE</option>
                        <option value="17">PI</option>
                        <option value="18">PR</option>
                        <option value="19">RJ</option>
                        <option value="20">RN</option>
                        <option value="21">RO</option>
                        <option value="22">RR</option>
                        <option value="23">RS</option>
                        <option value="24">SC</option>
                        <option value="25">SP</option>
                        <option value="26">SE</option>
                        <option value="27">TO</option>
                    </select>
                    <br>
                    <br>
                    <h6>Cidade:</h6>
                    <select id="cidades" name="cidade">
                    </select>
                    <br>
                    <br>
                    <h6>Bairro:</h6>
                    <input type="text" name="bairro" value="<?php print $bairro; ?>"">
                            <hr style=" color:white; height:10px;">

                    <?php
                    switch ($tipo) {
                        case "Colaborador":
                            print "<h6>Data de nascimento:</h6>
                                <input type=\"date\" name=\"data\" value=\"$data\">
                                <br>
                                <br>
                                <h6>Anos de experiência:</h6>
                                <input type=\"text\" name=\"experiencia\" value=\"$experiencia\">
                                <br>
                                <br>
                                <hr style=\"color:white; height:10px;\">
                                <h6>Sua área de ocupação:</h6>
                                <input type=\"text\" name=\"area\" value=\"$area\">
                                <br>
                                <br>
                                <hr style=\"color:white; height:10px;\">
                                <h6>Se precisar edite uma ou mais opções abaixo:</h6>
                                <label>Procurando Emprego</label>
                                <input type=\"checkbox\" class=\"check\" name=\"emprego\" value=\"Emprego\">
                                <br>
                                <label>Procurando Estágio</label>
                                <input type=\"checkbox\" class=\"check\" name=\"estagio\" value=\"Estágio\">
                                <br>
                                <label>Programa Jovem Aprendiz</label>
                                <input type=\"checkbox\" class=\"check\" name=\"jAprendiz\" value=\"Jovem Aprendiz\">
                                <br>
                                <label>Trainee</label>
                                <input type=\"checkbox\" class=\"check\" name=\"trainee\" value=\"Trainee\">
                                <br>
                                <br>
                                <hr style=\"color:white; height:10px;\">";
                            break;

                        case "Empresa":
                            print "<h6>Cnpj:</h6>
                                <p id=\"cnpjErro\" style=\"color:rgb(0,230,0);\">Cnpj correto!</p>
                                <input type=\"text\" name=\"cnpj\" onkeypress=\"$(this).mask('00.000.000/0000-00')\"
                                value=\"$cnpj\" oninput=\"validarCnpj()\" id=\"cnpj\">
                                <br>
                                <br>
                                <h6>Telefone:</h6>
                                <input type=\"text\" name=\"telefone\" onkeypress=\"$(this).mask('(00) 00000-0000')\" 
                                value=\"$telefone\">
                                <br>
                                <br>
                                <hr style=\"color:white; height:10px;\">
                                <h6>Trabalho(s) oferecido(s):</h6>
                                <textarea rows=\"8\" cols=\"35\" name=\"trabalho\">$trabalho</textarea>
                                <h6>Oferece estágios?</h6>
                                <select name=\"estagio\" id=\"estagio\">
                                    <option>Sim</option>
                                    <option>Não</option>
                                </select>
                                <br>
                                <br>
                                <h6>Sua nota de avaliação: $avaliacao</h6>
                                <br>
                                <br>
                                <hr style=\"color:white; height:10px;\">";
                            break;
                    }
                    ?>
                    <button id="btnCadastrar" type="submit" class="btn btn-outline-dark">Alterar dados</button>
                    <a href="ImagensPerfil/"><button type="button" class="btn btn-outline-dark">Alterar foto</button></a>
                    <?php
                    if ($tipo === "Colaborador") {
                        print "<a href=\"Curriculo/\"><button type=\"button\" class=\"btn btn-outline-dark\">Alterar currículo</button></a>";
                    }
                    ?>
                </form>
            </div>
        </div>
        <br>
        <br>
        <div class="row">
            <div id="postPrincipal" class="offset-3 col-lg-offset-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <hr style="color:rgb(0,0,0); height:10px;">
                <h4>Suas publicações:</h4>
                <h6>Ao clicar em concluir um post, as pessoas somente o verão ao entrar no seu perfil!</h6>
                <br>
                <?php
                $query2 = "SELECT * FROM posts WHERE idUserPost = ? AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
                $stm2 = $connection->prepare($query2);
                $stm2->bindParam(1, $id);

                $stm2->execute();

                while ($row = $stm2->fetch()) {
                    $idPost = $row["idPost"];
                    $data = $row["dataPost"];
                    $texto = $row["textoPost"];
                    $finalizado = $row["finalizadoPost"];
                    $nomeInteressado = $row["nomeInteressadoPost"];
                    $numInteressado = $row["numInteressadoPost"];
                    $imagemPost = $row["imagemPost"];

                    // 2000-00-00 hh:mm
                    $dia = substr($data, 8, 2);
                    $mes = substr($data, 5, 2);
                    $ano = substr($data, 0, 4);

                    $hora = substr($data, 11, 5);

                    $data = $dia . "/" . $mes . "/" . $ano . " às " . $hora;

                    if ($nomeInteressado != "") {
                        $nomeVazio = false;

                        //Corta os interessados nome por nome
                        $cortado = explode("/", $nomeInteressado);
                    } else {
                        $nomeVazio = true;
                    }

                    print "<div class=\"posts\">
                                <div class=\"postsCorpo\">
                                    <div class=\"fotoPosts\">";

                    #Se foto de perfil do user vazia
                    if ($foto == "") {
                        print "<img src=\"../Style/Images/Sem-foto.jpeg\">
                                        </div>";
                    } else {
                        print "<img src=\"../../DadosUsers/ImagensPerfil/$foto\">
                                        </div>";
                    }

                    print "<div class=\"nomePosts\">
                                <p>Você postou em $data</p>
                            </div>
                       </div>";

                    #Se o post já foi concluído
                    if ($finalizado === "Sim") {
                        print "<small>Post já concluído!</small>
                        <br>";
                    }

                    #Se tem foto no post
                    if ($imagemPost != "") {

                        print "<img src=\"../../DadosUsers/ImagensPost/$imagemPost\">
                            <br>
                            <br>";
                    }

                    print "<h6>$texto</h6>
                            <hr style=\"height: 5px; background-color: black;\">
                            <small>Total de interessados: $numInteressado</small>";

                    #Só para excluir o botão se o post tiver concluído
                    if ($finalizado !== "Sim") {
                        print "<a href=\"../Posts/ConcluirPost/?id=$idPost\">
                                    <button type=\"button\" class=\"btnPosts btn btn-outline-secondary\">Concluir post</button>
                                </a>";
                    }


                    print "<a title=\"Excluir post\" href=\"../Posts/ApagarPost/?id=$idPost\">
                                <img id=\"lixeira\" src=\"../Style/Images/lixeira.png\">
                            </a>
                            <br>";

                    #nomeVazio é se os nomes do interessado forem vazio
                    if (!$nomeVazio) {
                        print "<hr style=\"height: 10px; background-color: black;\">
                                <h6>Interessados:</h6>";

                        foreach ($cortado as $array => $valor) {
                            if ($valor != "") {
                                print "<p><a href=\"../Posts/VerPerfil/?email=$valor\">$valor</a> está interessado no seu post!</p>";
                            }
                        }
                    }

                    print "<hr style=\"height: 10px; background-color: black;\">
                        </div>
                        <hr style=\"height: 15px; background-color: grey;\">";
                }
                ?>
            </div>
        </div>
        <div class="row">
            <div id="interessadosVagas" class="offset-3 col-lg-offset-6 col-lg-6 col-md-6 col-sm-6 col-xs-6">
                <?php
                $query3 = "SELECT * FROM vagas WHERE idEmpresaVagas = ?;";
                $stm3 = $connection->prepare($query3);
                $stm3->bindParam(1, $id);

                $stm3->execute();

                while ($row = $stm3->fetch()) {
                    $ofertas = $row["ofertasVagas"];
                    $interessados = $row["interessadosVagas"];
                    $numInteressados = $row["numInteressadosVagas"];

                    if ($numInteressados == "") {
                        $numInteressados = 0;
                    }

                    if ($interessados != "") {
                        $interessados = explode("/", $interessados);
                    } else {
                        $interessados = "";
                    }

                    print "<h6>Vaga: $ofertas</h6>
                                <h6>Total de interessados: $numInteressados</h6>";

                    if ($interessados != "") {
                        print "<h6>Pessoas buscando esta vaga:";
                        foreach ($interessados as $cont => $valor) {
                            if ($valor != "") {
                                print "<br>
                                <a href=\"../Posts/VerPerfil/?email=$valor\">$valor</a>";
                            }
                        }

                        print "</h6>";
                    }

                    print "<hr style=\"height: 5px; background-color: black;\">";
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        <?php
        if ($tipo === "Colaborador") {
            print "//Seleciona o checkbox do colaborador
            $(window).on(\"load\", function() {
                let valores = [";
            foreach ($arrayProcu as $array => $valor) {
                if ($valor != "") {
                    print "\"$valor\",";
                }
            };
            print "];
                let checks = document.querySelectorAll(\".check\");
                checks.forEach(checkbox => {
                    if (valores.includes(checkbox.value)) {
                        checkbox.checked = true;
                    } else {
                        checkbox.checked = false;
                    }
                });
            })";
        } else {
            print "//Seleciona o sim/nao Estagio
            $(window).on(\"load\", function() {
                let estagio = \"$estagio\";
                let selectEstagio = document.getElementById(\"estagio\");
                for (let cont = 0; cont < selectEstagio.options.length; cont++) {
                    if (selectEstagio.options[cont].text === estagio) {
                        selectEstagio.options.selectedIndex = cont;
                        break;
                    }
                }
            })";
        }
        ?>


        //Seleciona o estado
        let nomeEstado = "<?php print $estado; ?>";
        let nomeCidade = "<?php print $cidade; ?>";
        let select = document.getElementById("estado");
        for (let cont = 0; cont < select.options.length; cont++) {
            if (select.options[cont].text === nomeEstado) {
                select.options.selectedIndex = cont;
                mostraCidade(select.options[select.selectedIndex].value);
                break;
            }
        }

        setTimeout(function() {
            selecionaCidade(nomeCidade)
        }, 500);
    </script>
</body>

</html>