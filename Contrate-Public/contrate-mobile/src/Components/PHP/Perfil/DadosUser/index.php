<?php
include_once "../../Connection/index.php";

$email = json_decode(file_get_contents("php://input", true));
$dados = [];

$query = "SELECT * FROM user WHERE emailUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email->email);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $id = $row["idUser"];
        $nome = $row["nomeUser"];
        $tipo = $row["tipoUser"];
        $estado = $row["estadoUser"];
        $cidade = $row["cidadeUser"];
        $bairro = $row["bairroUser"];
        $foto = $row["fotoUser"];
        $bio = $row["bioUser"];

        switch ($tipo) {
            case "Colaborador":
                $data = $row["dataUser"];
                $experiencia = $row["experienciaUser"];
                
                $query1 = "SELECT * FROM colaborador WHERE idUserColaborador = ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $id);

                if ($stm1->execute()) {

                    while ($row = $stm1->fetch()) {
                        $area = $row["areaColaborador"];
                        $procurando = $row["procurandoColaborador"];

                        $dados = [
                            "tipo" => $tipo,
                            "id" => $id,
                            "nome" => $nome,
                            "email" => $email->email,
                            "data" => $data,
                            "experiencia" => $experiencia,
                            "estado" => $estado,
                            "cidade" => $cidade,
                            "bairro" => $bairro,
                            "foto" => $foto,
                            "bio" => $bio,
                            "area" => $area,
                            "procurando" => $procurando
                        ];
                    }
                }
                break;

            case "Empresa":
                $query1 = "SELECT * FROM empresa WHERE idUserEmpresa = ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $id);

                if ($stm1->execute()) {

                    while ($row = $stm1->fetch()) {
                        $cnpj = $row["cnpjEmpresa"];
                        $telefone = $row["telefoneEmpresa"];
                        $trabalho = $row["trabalhoEmpresa"];
                        $estagio = $row["estagioEmpresa"];

                        $dados = [
                            "tipo" => $tipo,
                            "id" => $id,
                            "nome" => $nome,
                            "cnpj" => $cnpj,
                            "email" => $email->email,
                            "estado" => $estado,
                            "cidade" => $cidade,
                            "bairro" => $bairro,
                            "foto" => $foto,
                            "bio" => $bio,
                            "telefone" => $telefone,
                            "trabalho" => $trabalho,
                            "estagio" => $estagio
                        ];
                    }
                }
                break;
        }
    }
}
    print json_encode($dados);
?>