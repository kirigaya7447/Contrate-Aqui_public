<?php
    include_once "../Conexao/db.php";

    $id = $_POST["id"];
    $tipo = $_POST["tipo"];
    $nome = $_POST["nome"];
    $bio = $_POST["bio"];
    $estado = $_POST["estado"];
    $cidade = $_POST["cidade"];
    $bairro = $_POST["bairro"];

    switch ($estado) {
        case 1:
            $estado = "AC";
            break;
    
        case 2:
            $estado = "AL";
            break;
    
        case 3:
            $estado = "AM";
            break;
    
        case 4:
            $estado = "AP";
            break;
    
        case 5:
            $estado = "BA";
            break;
    
        case 6:
            $estado = "CE";
            break;
    
        case 7:
            $estado = "DF";
            break;
    
        case 8:
            $estado = "ES";
            break;
    
        case 9:
            $estado = "GO";
            break;
    
        case 10:
            $estado = "MA";
            break;
    
        case 11:
            $estado = "MG";
            break;
    
        case 12:
            $estado = "MS";
            break;
    
        case 13:
            $estado = "MT";
            break;
    
        case 14:
            $estado = "PA";
            break;
    
        case 15:
            $estado = "PB";
            break;
    
        case 16:
            $estado = "PE";
            break;
    
        case 17:
            $estado = "PI";
            break;
    
        case 18:
            $estado = "PR";
            break;
    
        case 19:
            $estado = "RJ";
            break;
    
        case 20:
            $estado = "RN";
            break;
    
        case 21:
            $estado = "RO";
            break;
    
        case 22:
            $estado = "RR";
            break;
    
        case 23:
            $estado = "RS";
            break;
    
        case 24:
            $estado = "SC";
            break;
    
        case 25:
            $estado = "SP";
            break;
    
        case 26:
            $estado = "SE";
            break;
    
        case 27:
            $estado = "TO";
            break;
    
        default:
            $estado = "";
            $cidade = "";
            break;
    }
    
    $url = "Location: index.php";

    switch ($tipo) {
        case "Colaborador":
            $data = $_POST["data"];
            $experiencia = $_POST["experiencia"];
            $area = $_POST["area"];
            $procura = null;

            if(isset($_POST["emprego"])){
                $procura = $_POST["emprego"] . "/";
            }

            if(isset($_POST["estagio"])){
                $procura = $procura . $_POST["estagio"] . "/";
            }
            
            if(isset($_POST["jAprendiz"])){
                $procura = $procura . $_POST["jAprendiz"] . "/";
            }
            
            if(isset($_POST["trainee"])){
                $procura = $procura . $_POST["trainee"];
            }


            $query = "UPDATE user SET nomeUser = ?, bioUser = ?, estadoUser = ?, 
            cidadeUser = ?, bairroUser = ?, dataUser = ?, experienciaUser = ?
            WHERE idUser LIKE ?;";
            $stm = $connection->prepare($query);
            $stm->bindParam(1, $nome);
            $stm->bindParam(2, $bio);
            $stm->bindParam(3, $estado);
            $stm->bindParam(4, $cidade);
            $stm->bindParam(5, $bairro);
            $stm->bindParam(6, $data);
            $stm->bindParam(7, $experiencia);
            $stm->bindParam(8, $id);

            if($stm->execute()){
                $query1 = "UPDATE colaborador SET areaColaborador = ?, procurandoColaborador = ? WHERE idUserColaborador LIKE ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $area);
                $stm1->bindParam(2, $procura);
                $stm1->bindParam(3, $id);
                
                $stm1->execute();
            }
            break;

        case "Empresa":
            $cnpj = $_POST["cnpj"];
            $telefone = $_POST["telefone"];
            $trabalho = $_POST["trabalho"];
            $estagio = $_POST["estagio"];

            $query = "UPDATE user SET nomeUser = ?, bioUser = ?, estadoUser = ?, 
            cidadeUser = ?, bairroUser = ? WHERE idUser LIKE ?;";
            $stm = $connection->prepare($query);
            $stm->bindParam(1, $nome);
            $stm->bindParam(2, $bio);
            $stm->bindParam(3, $estado);
            $stm->bindParam(4, $cidade);
            $stm->bindParam(5, $bairro);
            $stm->bindParam(6, $id);

            if($stm->execute()){
                $query1 = "UPDATE empresa SET cnpjEmpresa = ?, trabalhoEmpresa = ?, estagioEmpresa = ?,
                telefoneEmpresa = ? WHERE idUserEmpresa LIKE ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $cnpj);
                $stm1->bindParam(2, $trabalho);
                $stm1->bindParam(3, $estagio);
                $stm1->bindParam(4, $telefone);
                $stm1->bindParam(5, $id);

                $stm1->execute();
            }
            break;
    }

    header($url);
?>