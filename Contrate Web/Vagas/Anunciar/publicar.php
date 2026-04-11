<?php
include_once "../../Conexao/db.php";
session_start();

$url = "Location: ../index.php";

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $query = "SELECT idUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $email);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $id = $row["idUser"];

            $vaga = $_POST["vaga"];
            $num = $_POST["numero"];
            $descricao = $_POST["descricao"];
            $requisitos = $_POST["requisito"];

            $query1 = "INSERT INTO vagas(idEmpresaVagas, ofertasVagas, numVagas, descricaoVagas, requisicaoVagas) VALUES(?,?,?,?,?);";
            $stm1 = $connection->prepare($query1);
            $stm1->bindParam(1, $id);
            $stm1->bindParam(2, $vaga);
            $stm1->bindParam(3, $num);
            $stm1->bindParam(4, $descricao);
            $stm1->bindParam(5, $requisitos);

            $stm1->execute();
        }
    }
} else {
    $url = "Location: ../../Login/index.php";
}
    print "<h2>$url</h2>";
//header($url);
