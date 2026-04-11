<?php
$nome = $_POST["nome"];
$estado = $_POST["estado"];
$cidade = $_POST["cidade"];
$bairro = $_POST["bairro"];
$tipo = $_POST["tipo"];
$procurando = null;

if($tipo === "Colaborador"){
    if(isset($_POST["emprego"])){
        $procurando = $_POST["emprego"] . "/";
    }
    if(isset($_POST["estagio"])){
        $procurando = $procurando . $_POST["estagio"] . "/";
    }
    if(isset($_POST["jAprendiz"])){
        $procurando = $procurando . $_POST["jAprendiz"] . "/";
    }
    if(isset($_POST["trainee"])){
        $procurando = $procurando . $_POST["trainee"];
    }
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
            <h1>Última etapa do cadastro</h1>
        </div>
        <div class="row">
            <div id="cad" class="offset-lg-4 offset-md-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <form method="post" action="finalizar.php">
                    <input type="hidden" name="nome" value="<?php print "$nome"; ?>">
                    <input type="hidden" name="estado" value="<?php print "$estado"; ?>">
                    <input type="hidden" name="cidade" value="<?php print "$cidade"; ?>">
                    <input type="hidden" name="bairro" value="<?php print "$bairro"; ?>">
                    <input type="hidden" name="tipo" value="<?php print "$tipo"; ?>">
                    <input type="hidden" name="procurando" value="<?php print "$procurando"; ?>">

                    <input type="email" name="email" placeholder="Seu email:" class="form-control">
                    <br>
                    <?php
                    switch ($tipo) {
                        case "Colaborador":
                            print "<label>Sua data de nascimento:</label>
                            <input type=\"date\" name=\"data\" class=\"form-control\">
                            <br>
                            <input type=\"text\" class=\"form-control\" name=\"area\" placeholder=\"Sua área de ocupação ou estudo:\">
                            <br>";
                            break;

                        case "Empresa":
                            print "<input placeholder=\"Telefone:\" class=\"form-control\" name=\"telefone\" 
                            onkeypress=\"$(this).mask('(00) 00000-0000')\">
                            <br>
                            <p id=\"cnpjErro\" style=\"color:rgb(0,230,0);\">Cnpj correto!</p>
                            <input id=\"cnpj\" oninput=\"validarCnpj()\" type=\"text\" 
                            class=\"form-control\" name=\"cnpj\" placeholder=\"Seu cnpj:\" 
                            onkeypress=\"$(this).mask('00.000.000/0000-00')\">
                            <br>
                            <label>O(s) trabalho(s) ofertado(s):</label>
                            <br>
                            <textarea name=\"trabalho\" cols=\"30\" rows=\"5\"></textarea>
                            <br>
                            <br>";
                            break;
                    }
                    ?>
                    <p id="senErro" style="color:rgb(0,230,0);">Correto</p>
                    <input type="password" name="senha" id="senha" oninput="validarSen()" placeholder="Sua senha:">
                    <button type="button" id="btnSenha" class="btn btn-primary" onclick="verSenha(1)">Visualizar</button>
                    <br>
                    <br>
                    <input type="password" id="senha2" oninput="validarSen()" placeholder="Confirme a senha:">
                    <button type="button" id="btnSenha2" class="btn btn-primary" onclick="verSenha(2)">Visualizar</button>
                    <br>
                    <br>
                    <button type="submit" id="btnCadastrar" class="btn btn-outline-success">Cadastrar</button>
                    <br>
                    <br>
                    <small>
                        * Ao realizar o seu cadastro seus dados serão apenas compartilhados na empresa. Seu e-mail será 
                        usado para contato e recebimento de notificações. 
                        <?php if($tipo === "Empresa"){ print "O cnpj será usado para validação das informações fornecidas.";}?>
                    </small>
                </form>
            </div>
        </div>
    </div>
</body>

</html>