<?php
include_once "../../Connection/index.php";

$dadosRecebidos = json_decode(file_get_contents("php://input", true));
$email = $dadosRecebidos->email;
$tipo = $dadosRecebidos->tipo;

$dados = [];

$query = "SELECT * FROM user WHERE emailUser LIKE ? AND tipoUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);
$stm->bindParam(2, $tipo);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $id = $row["idUser"];
        $nome = $row["nomeUser"];
        $estado = $row["estadoUser"];
        $cidade = $row["cidadeUser"];
        $bairro = $row["bairroUser"];
        $foto = $row["fotoUser"];
        $bio = $row["bioUser"];

        if ($tipo === "Colaborador") {
            $data = $row["dataUser"];
            $experiencia = $row["experienciaUser"];

            $query1 = "SELECT * FROM colaborador WHERE idUserColaborador = ?;";
            $stm1 = $connection->prepare($query1);
            $stm1->bindParam(1, $id);

            if ($stm1->execute()) {
                while ($row = $stm1->fetch()) {
                    $area = $row["areaColaborador"];
                    $procura = $row["procurandoColaborador"];

                    $dados = [
                        "id" => $id,
                        "tipo" => $tipo,
                        "nome" => $nome,
                        "email" => $email,
                        "estado" => $estado,
                        "cidade"  => $cidade,
                        "bairro" => $bairro,
                        "data" => $data,
                        "experiencia" => $experiencia,
                        "foto" => $foto,
                        "bio" => $bio,
                        "area" => $area,
                        "procurando" => $procura
                    ];
                }
            }
        } else {
            $query1 = "SELECT * FROM empresa WHERE idUserEmpresa = ?;";
            $stm1 = $connection->prepare($query1);
            $stm1->bindParam(1, $id);

            if ($stm1->execute()) {
                while ($row = $stm1->fetch()) {
                    $cnpj = $row["cnpjEmpresa"];
                    $telefone = $row["telefoneEmpresa"];
                    $trabalho = $row["trabalhoEmpresa"];
                    $estagio = $row["estagioEmpresa"];
                    $avaliacao = $row["avaliacaoEmpresa"];
                    $numAvaliacao = $row["numAvaliacaoEmpresa"];
                    $emailAvaliacao = $row["emailAvaliacaoEmpresa"];

                    $dados = [
                        "id" => $id,
                        "tipo" => $tipo,
                        "nome" => $nome,
                        "email" => $email,
                        "estado" => $estado,
                        "cidade"  => $cidade,
                        "bairro" => $bairro,
                        "foto" => $foto,
                        "bio" => $bio,
                        "cnpj" => $cnpj,
                        "telefone" => $telefone,
                        "trabalho" => $trabalho,
                        "estagio" => $estagio,
                        "avaliacao" => $avaliacao,
                        "numAvaliacao" => $numAvaliacao,
                        "emailAvaliacao" => $emailAvaliacao
                    ];
                }
            }
        }
    }
}

print json_encode($dados);
?>