<?php
include_once "../Conexao/db.php";
session_start();

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $query = "SELECT nomeUser, fotoUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $email);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $nome = $row["nomeUser"];
            $foto = $row["fotoUser"];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <link rel="icon" type="image/x-icon" href="../Style/Images/logoApp.jpg">
    <title>Login</title>
    <meta charset="utf-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="../Style/style.css">
    <script src="../Style/javaScript.js"></script>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <?php
                $localWeb = "Login";
                include_once "../Conexao/navbar.php";
            ?>
        </div>
        <div class="row">
            <div style="margin-top: 150px;"></div>
        </div>
        <div class="row">
            <div id="login" class="offset-lg-4 offset-md-4 col-lg-4 col-md-4 col-sm-12 col-xs-12">
                <form method="post" action="../Conexao/login.php">
                    <h2>Contrate Aqui</h2>
                    <input name="user" placeholder="E-mail:" type="email">
                    <br>
                    <br>
                    <input name="senha" id="senha" placeholder="Senha:" type="password">
                    <br>
                    <br>
                    <button id="btnSenha" type="button" class="btn btn-outline-secondary" onclick="verSenha(1)">Visualizar</button>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-outline-dark">Fazer login</button>
                    <hr style="height: 3px; background-color: black;">
                    <a href="../Vagas/">
                        <button type="button" class="btn btn-outline-success">Ver as vagas</button>
                    </a>
                    <br>
                    <br>
                    <small>Não tem uma conta? <a href="../Cadastro/">Cadastre-se</a></small>
                </form>
            </div>
        </div>
    </div>
</body>
<html>