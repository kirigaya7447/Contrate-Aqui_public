<?php
include_once "../../Connection/index.php";

if (isset($_GET["tipo"])) {
    $tipo = $_GET["tipo"];
} else {
    $tipo = "Visitante";
}

$posts = [];
switch ($tipo) {
    case "Colaborador":
        $query = "SELECT * FROM posts WHERE publicoPost LIKE \"Colaborador\" AND 
            finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
        break;

    case "Empresa":
        $query = "SELECT * FROM posts WHERE publicoPost LIKE \"Empresa\" AND 
            finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" ORDER BY dataPost DESC;";
        break;

    default:
        $query = "SELECT * FROM posts WHERE finalizadoPost LIKE \"Não\" AND apagadoPost LIKE \"Não\" 
            ORDER BY dataPost DESC;";
        break;
}
$stm = $connection->prepare($query);
if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $idUserPost = $row["idUserPost"];
        $data = $row["dataPost"];
        $texto = $row["textoPost"];
        $imagem = $row["imagemPost"];
        $nomeInteressados = $row["nomeInteressadoPost"];
        $numInteressados = $row["numInteressadoPost"];

        $query1 = "SELECT nomeUser, emailUser, fotoUser, tipoUser FROM user WHERE idUser = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $idUserPost);
        $stm1->execute();
        while ($row = $stm1->fetch()) {
            $nomeUserPost = $row["nomeUser"];
            $emailUserPost = $row["emailUser"];
            $fotoUserPost = $row["fotoUser"];
            $tipoUserPost = $row["tipoUser"];

            $cont = sizeof($posts);
            $values = [
                "id" => $cont + 1,
                "data" => $data,
                "texto" => $texto,
                "imagem" => $imagem,
                "nomeInteressados" => $nomeInteressados,
                "numInteressados" => $numInteressados,
                "nomeUser" => $nomeUserPost,
                "emailUser" => $emailUserPost,
                "fotoUser" => $fotoUserPost,
                "tipoUser" => $tipoUserPost
            ];

            array_push($posts, $values);
        }
    }
}
print json_encode($posts);
?>