<?php
include_once "../../Connection/index.php";

$dadosRecebidos = json_decode(file_get_contents("php://input", true));

$retorno = [];

$id = $dadosRecebidos->id;
$tipo = $dadosRecebidos->tipo;
$nome = $dadosRecebidos->nome;
$email = $dadosRecebidos->email;
$estado = $dadosRecebidos->estado;
$cidade = $dadosRecebidos->cidade;
$bairro = $dadosRecebidos->bairro;
$bio = $dadosRecebidos->bio;

if ($tipo === "Colaborador") {
    $data = $dadosRecebidos->data;
    $area = $dadosRecebidos->area;
    $experiencia = $dadosRecebidos->experiencia;
    $procurando = $dadosRecebidos->procurando;

    $query = "UPDATE user SET nomeUser = ?, emailUser = ?, estadoUser = ?, cidadeUser = ?, 
    bairroUser = ?, dataUser = ?, experienciaUser = ?, bioUser = ? WHERE idUser = ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $nome);
    $stm->bindParam(2, $email);
    $stm->bindParam(3, $estado);
    $stm->bindParam(4, $cidade);
    $stm->bindParam(5, $bairro);
    $stm->bindParam(6, $data);
    $stm->bindParam(7, $experiencia);
    $stm->bindParam(8, $bio);
    $stm->bindParam(9, $id);

    if ($stm->execute()) {
        $retorno = ["funcionando" => true];

        $query1 = "UPDATE colaborador SET areaColaborador = ?, procurandoColaborador = ?
        WHERE idUserColaborador = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $area);
        $stm1->bindParam(2, $procurando);
        $stm1->bindParam(3, $id);

        if ($stm1->execute()) {
            $retorno = ["funcionando" => true];
        } else {
            $retorno = ["funcionando" => false];
        }
    } else {
        $retorno = ["funcionando" => false];
    }
} else {
    $cnpj = $dadosRecebidos->cnpj;
    $telefone = $dadosRecebidos->telefone;
    $trabalho = $dadosRecebidos->trabalho;
    $estagio = $dadosRecebidos->estagio;

    $query = "UPDATE user SET nomeUser = ?, emailUser = ?, estadoUser = ?, cidadeUser = ?, 
    bairroUser = ?, bioUser = ? WHERE idUser = ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $nome);
    $stm->bindParam(2, $email);
    $stm->bindParam(3, $estado);
    $stm->bindParam(4, $cidade);
    $stm->bindParam(5, $bairro);
    $stm->bindParam(6, $bio);
    $stm->bindParam(7, $id);

    if ($stm->execute()) {
        $retorno = ["funcionando" => true];

        $query1 = "UPDATE empresa SET cnpjEmpresa = ?, telefoneEmpresa = ?, 
        trabalhoEmpresa = ?, estagioEmpresa = ? WHERE idUserEmpresa = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $cnpj);
        $stm1->bindParam(2, $telefone);
        $stm1->bindParam(3, $trabalho);
        $stm1->bindParam(4, $estagio);
        $stm1->bindParam(5, $id);

        if ($stm1->execute()) {
            $retorno = ["funcionando" => true];
        } else {
            $retorno = ["funcionando" => false];
        }
    } else {
        $retorno = ["funcionando" => false];
    }
}

print json_encode($retorno);
?>