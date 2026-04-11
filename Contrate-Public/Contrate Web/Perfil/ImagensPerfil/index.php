<?php
session_start();
include_once "../../Conexao/db.php";

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $query = "SELECT nomeUser, fotoUser FROM user WHERE emailUser LIKE ?;";
        $stm = $connection->prepare($query);
        $stm->bindParam(1, $email);

        if($stm->execute()){
            while($row = $stm->fetch()){
                $nome = $row["nomeUser"];
                $foto = $row["fotoUser"];
            }
        }
} else {
    header("Location: ../../login.php");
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
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <script src="../../Style/javaScript.js"></script>
    <title>Alterar Foto</title>
</head>

<body>
    
    <nav id="nav" class="navbar navbar-expand-lg navbar-light bg-dark">
            <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
                <ul>
                    <li><img id="logo" src="../../Style/Images/logoCA.png"></li>
                    <li><h4>Contrate Aqui</h4></li>
                    <?php 
                        print "<li><div class=\"dropdownInte\">";
                
                        if(isset($_SESSION["email"])){
                            if($foto == ""){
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
            <div style="margin-top: 150px;"></div>
        </div>
        <div class="row">
            <div id="principalSimples" class="offset-4 col-lg-offset-4 col-lg-4 col-md-4">
                <form method="post" action="foto.php" enctype="multipart/form-data">
                    <input name="email" type="hidden" value="<?php print $email;?>">
                    <h4>Selecione sua foto de perfil:</h4>
                    <br>
                    <input name="foto" type="file">
                    <br>
                    <br>
                    <br>
                    <button type="submit" class="btn btn-primary">Inserir imagem</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>