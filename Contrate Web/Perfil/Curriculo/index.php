<?php
include_once "../../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $user = $_SESSION["email"];

    $query = "SELECT * FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $user);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $nome = $row["nomeUser"];
            $estado = $row["estadoUser"];
            $cidade = $row["cidadeUser"];
            $bairro = $row["bairroUser"];
            $nascimento = $row["dataUser"];
            $foto = $row["fotoUser"];
            $tipo = $row["tipoUser"];
        }

        #2023-11-24
        $dataAtual = new DateTime();
        $dataAtual = $dataAtual->format('Y-m-d');
        $anoAtual = substr($dataAtual, 0, 4);
        $mesAtual = substr($dataAtual, 5, 2);
        $diaAtual = substr($dataAtual, 8, 2);

        $nascimentoAno = substr($nascimento, 0, 4);
        $nascimentoMes = substr($nascimento, 5, 2);
        $nascimentoDia = substr($nascimento, 8, 2);

        #Verificação se a pessoa </</</</<NÃO>\>\>\>\> fez aniversário
        if($nascimentoMes >= $mesAtual){
            if($nascimentoDia >= $diaAtual){
                $anoAtual = $anoAtual - 1;
            }
        }

        $idade = $anoAtual - $nascimentoAno;
    }
} else {
    header("Location: ../../");
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="../../Style/Images/logoApp.jpg">
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <link rel="stylesheet" type="text/css" href="../../Style/style.css">
    <script src="../../Style/javaScript.js"></script>
    <title>Currículo</title>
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
                                    <a href=\"../../Posts/Postar/\">Fazer postagem</a>
                                    <a href=\"../\">Perfil</a>
                                    <a href=\"../../Pesquisa/\">Pesquisar</a>
                                    <a href=\"../../\">Posts</a>
                                    <a href=\"../../Vagas/\">Vagas</a>
                                    <a href=\"../../Conexao/fecha.php\">Logout</a>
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
            <div style="margin-top: 150px;">
            </div>
        </div>
        <div class="row">
            <div id="divCurriculo" class="offset-4 col-lg-4 col-md-4 col-sm-4 col-xs-4">
                <h3>Você já possui um currículo pronto?</h3>
                <input onclick="revelaCurriculo(this.value)" name="seleciona" type="radio" value="Sim">
                <label>Sim</label>
                <br>
                <br>
                <input onclick="revelaCurriculo(this.value)" name="seleciona" type="radio" value="Não">
                <label>Não</label>
                <br>
                <br>
                <div id="subirCurriculo" hidden="true">
                    <form method="post" action="subirCurriculo.php" enctype="multipart/form-data">
                        <h6>Anexe seu currículo:</h6>
                        <input name="curriculoProprio" type="file">
                        <br>
                        <button type="submit" class="btn btn-outline-success">Enviar</button>
                    </form>
                </div>
                <br>


                <div id="fazerCurriculo" hidden="true">
                    <form method="post" action="curriculoPronto.php">
                        <h4>Faça seu próprio currículo:</h4>
                        <br>
                        <h6>Seu nome:</h6>
                        <input id="nome" name="nome" oninput="preencherCurriculo()" type="text" value="<?php print $nome; ?>">
                        <br>
                        <br>
                        <h6>Idade:</h6>
                        <input id="idade" name="idade" oninput="preencherCurriculo()" type="number" value="<?php print $idade; ?>">
                        <br>
                        <br>
                        <h6>E-mail:</h6>
                        <input id="email" name="email" oninput="preencherCurriculo()" type="email" value="<?php print $user; ?>">
                        <br>
                        <br>
                        <h6>Estado:</h6>
                        <input id="estado" name="estado" oninput="preencherCurriculo()" type="text" value="<?php print $estado; ?>">
                        <br>
                        <h6>Cidade:</h6>
                        <input id="cidade" name="cidade" oninput="preencherCurriculo()" type="text" value="<?php print $cidade; ?>">
                        <br>
                        <h6>Bairro:</h6>
                        <input id="bairro" name="bairro" oninput="preencherCurriculo()" type="text" value="<?php print $bairro; ?>">
                        <br>
                        <br>
                        <h6>Digite um telefone para contato:</h6>
                        <input id="telefone" name="telefone" oninput="preencherCurriculo()" type="text" placeholder="(00) 00000-0000" onkeypress="$(this).mask('(00) 00000-0000')">
                        <br>
                        <br>
                        <h6>Digite sua nacionalidade:</h6>
                        <input id="nacionalidade" name="nacionalidade" oninput="preencherCurriculo()" type="text">
                        <br>
                        <br>
                        <h6>Descreva seu objetivo para com a empresa:</h6>
                        <textarea id="objetivo" name="objetivo" oninput="preencherCurriculo()" rows="5" cols="25"></textarea>
                        <br>
                        <br>
                        <h6>Sua escolaridade e a(s) escola(s) onde realizou:</h6>
                        <textarea id="escolaridade" name="escolaridade" oninput="preencherCurriculo()" rows="5" cols="25"></textarea>
                        <br>
                        <br>
                        <h6>Conhecimentos de coisas ou áreas que você possui:</h6>
                        <textarea id="conhecimentos" name="conhecimentos" oninput="preencherCurriculo()" rows="5" cols="25"></textarea>
                        <br>
                        <br>
                        <h6>Possui CNH?</h6>
                        <input onclick="revelaCNH(this.value)" oninput="preencherCurriculo()" name="selecionaCNH" type="radio" value="Sim">
                        <label>Sim</label>
                        <input onclick="revelaCNH(this.value)" oninput="preencherCurriculo()" name="selecionaCNH" type="radio" value="Não">
                        <label>Não</label>
                        <select id="tipoCNH" hidden="true" name="cnh" oninput="preencherCurriculo()">
                            <option value="Tipo A">Tipo A</option>
                            <option value="Tipo B">Tipo B</option>
                            <option value="Tipo C">Tipo C</option>
                            <option value="Tipo D">Tipo D</option>
                            <option value="Tipo E">Tipo E</option>
                        </select>
                        <br>
                        <br>
                        <h6>Algum curso que realizou?</h6>
                        <input id="cursos" name="curso" type="text" oninput="preencherCurriculo()">
                        <br>
                        <br>
                        <h6>Já trabalhou em algum lugar anteriormente?</h6>
                        <h6>Abaixo coloque o número de locais que já trabalhou:</h6>
                        <small>Máximo de 5.</small>
                        <br>
                        <input type="number" id="trabalhos" value="1" name="numTrabalho" oninput="modificaDivTrabalho(this.value)">
                        <br>
                        <br>
                        <div id="divTrabalho">
                            <label class="eleTrabalho" style="display: inline;">Empresa:</label>
                            <br>
                            <input type="text" class="eleTrabalho" name="empresa1" style="display: inline;">
                            <br>
                            <label class="eleTrabalho" style="display: inline;">Cargo:</label>
                            <br>
                            <input type="text" class="eleTrabalho" name="cargo1" style="display: inline;">
                        </div>
                        <br>
                        <br>
                        <button type="submit" class="btn btn-outline-success">Carregar currículo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
<script>
    window.onload = preencherCurriculo();
</script>

</html>