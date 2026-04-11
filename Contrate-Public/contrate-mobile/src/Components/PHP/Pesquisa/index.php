<?php
include_once "../Connection/index.php";

    $resposta = [];
if (isset($_GET["pesquisa"])) {
    $pesquisa = $_GET["pesquisa"];
    $pesquisando = "%" . $pesquisa . "%";

    $query = "SELECT nomeUser, tipoUser, emailUser, fotoUser FROM user WHERE emailUser LIKE ? OR nomeUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $pesquisando);
    $stm->bindParam(2, $pesquisando);

    if ($stm->execute()) {
        while ($row = $stm->fetch()) {
            $nome = $row["nomeUser"];
            $tipo = $row["tipoUser"];
            $email = $row["emailUser"];
            $foto = $row["fotoUser"];

            $cont = sizeof($resposta);
            $perfil = [
                "id" => $cont + 1,
                "nome" => $nome,
                "email" => $email,
                "tipo" => $tipo,
                "foto" => $foto
            ];

            array_push($resposta, $perfil);
        }
    }
} else {
    $erro = [
        "erro" => true
    ];

    array_push($resposta, $erro);
}

print json_encode($resposta);
?>