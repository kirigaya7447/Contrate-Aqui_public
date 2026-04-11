<?php
include_once "../Connection/index.php";

$vagas = [];
$cont = 0;

if (isset($_GET["pesquisa"])) {
    $pesquisa = $_GET["pesquisa"];
    $pesquisando = "%" . $pesquisa . "%";

    $query = "SELECT vagas.idVagas, vagas.idEmpresaVagas, vagas.ofertasVagas, vagas.descricaoVagas, 
vagas.requisicaoVagas, vagas.numVagas, vagas.interessadosVagas, user.nomeUser, 
user.emailUser, empresa.telefoneEmpresa FROM vagas INNER JOIN empresa 
ON vagas.idEmpresaVagas = empresa.idUserEmpresa INNER JOIN user ON vagas.idEmpresaVagas = user.idUser 
WHERE vagas.ofertasVagas LIKE ? OR user.nomeUser LIKE ? OR vagas.numVagas = ? 
ORDER BY user.nomeUser ASC;";

    $stm = $connection->prepare($query);
    $stm->bindParam(1, $pesquisando);
    $stm->bindParam(2, $pesquisando);
    $stm->bindParam(3, $pesquisa);
} else {
    $query = "SELECT vagas.idVagas, vagas.idEmpresaVagas, vagas.ofertasVagas, vagas.descricaoVagas, 
vagas.requisicaoVagas, vagas.numVagas, vagas.interessadosVagas, user.nomeUser, 
user.emailUser FROM vagas INNER JOIN empresa 
ON vagas.idEmpresaVagas = empresa.idUserEmpresa INNER JOIN user ON vagas.idEmpresaVagas = user.idUser
ORDER BY user.nomeUser ASC;";

    $stm = $connection->prepare($query);
}

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $idVagas = $row["idVagas"];
        $idEmpresa = $row["idEmpresaVagas"];
        $oferta = $row["ofertasVagas"];
        $descricao = $row["descricaoVagas"];
        $requisito = $row["requisicaoVagas"];
        $numVaga = $row["numVagas"];
        $interessados = $row["interessadosVagas"];
        $nomeUser = $row["nomeUser"];
        $email = $row["emailUser"];

        $idJSON = sizeof($vagas);
        $preencheVaga = [
            "id" => $idJSON + 1,
            "idVaga" => $idVagas,
            "idEmpresa" => $idEmpresa,
            "oferta" => $oferta,
            "descricao" => $descricao,
            "requisitos" => $requisito,
            "numVaga" => $numVaga,
            "interessados" => $interessados,
            "nome" => $nomeUser,
            "email" => $email
        ];

        array_push($vagas, $preencheVaga);
    }
} else {
    print "Erro!";
}

print json_encode($vagas);
?>