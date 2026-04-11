<?php
    include_once "../Conexao/db.php";
    session_start();

    $nome = $_POST["nome"];
    $estado = $_POST["estado"];
    $cidade = $_POST["cidade"];
    $bairro = $_POST["bairro"];
    $tipo = $_POST["tipo"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $url = "Location: ../Login/index.php";

    $senhaHash = hash('sha256', $senha);

    switch($tipo){
        case "Colaborador":
            $area = $_POST["area"];
            $data = $_POST["data"];
            $procurando = $_POST["procurando"];

            $query = "INSERT INTO user(nomeUser, estadoUser, cidadeUser, 
            bairroUser, tipoUser, dataUser, emailUser, senhaUser) VALUES(?,?,?,?,?,?,?,?);";
            $stm = $connection->prepare($query);
            $stm->bindParam(1, $nome);
            $stm->bindParam(2, $estado);
            $stm->bindParam(3, $cidade);
            $stm->bindParam(4, $bairro);
            $stm->bindParam(5, $tipo);
            $stm->bindParam(6, $data);
            $stm->bindParam(7, $email);
            $stm->bindParam(8, $senhaHash);

            if($stm->execute()){
                $query1 = "SELECT idUser FROM user WHERE emailUser LIKE ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $email);

                $stm1->execute();

                while($row = $stm1->fetch()){
                    $id = $row["idUser"];
                }

                $query2 = "INSERT INTO colaborador(idUserColaborador, areaColaborador, 
                procurandoColaborador) VALUES(?,?,?);";
                $stm2 = $connection->prepare($query2);
                $stm2->bindParam(1, $id);
                $stm2->bindParam(2, $area);
                $stm2->bindParam(3, $procurando);

                $stm2->execute();
                $_SESSION["email"] = $email;
                $url = "Location: ../index.php";
            }
            else{
                print "<p>Erro na inserção do Colaborador:</p>";
            }
            break;

        case "Empresa":
            $cnpj = $_POST["cnpj"];
            $telefone = $_POST["telefone"];
            $trabalho = $_POST["trabalho"];

            $query = "INSERT INTO user(nomeUser, estadoUser, cidadeUser, bairroUser, tipoUser, 
            dataUser, emailUser, senhaUser) VALUES(?,?,?,?,?,?,?,?);";
            $stm = $connection->prepare($query);
            $stm->bindParam(1, $nome);
            $stm->bindParam(2, $estado);
            $stm->bindParam(3, $cidade);
            $stm->bindParam(4, $bairro);
            $stm->bindParam(5, $tipo);
            $stm->bindParam(6, $data);
            $stm->bindParam(7, $email);
            $stm->bindParam(8, $senhaHash);

            if($stm->execute()){
                $query1 = "SELECT idUser FROM user WHERE emailUser LIKE ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $email);
                
                $stm1->execute();

                while($row = $stm1->fetch()){    
                    print "Executou";
                    $id = $row["idUser"];
                }

                $query2 = "INSERT INTO empresa(idUserEmpresa, cnpjEmpresa, telefoneEmpresa, 
                trabalhoEmpresa, estagioEmpresa, avaliacaoEmpresa, numAvaliacaoEmpresa) 
                VALUES(?,?,?,?,\"Não\",0,0);";
                $stm2 = $connection->prepare($query2);
                $stm2->bindParam(1, $id);
                $stm2->bindParam(2, $cnpj);
                $stm2->bindParam(3, $telefone);
                $stm2->bindParam(4, $trabalho);

                $stm2->execute();
                print "$cnpj, $telefone, $id e $trabalho";
                $_SESSION["email"] = $email;
                $url = "Location: ../index.php";
            }
            else{
                print "<p>Erro na inserção da Empresa</p>";
            }
            break;
    }

    header($url);
?>