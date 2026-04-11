<?php
    include_once "../../Conexao/db.php";
    session_start();

    if(!isset($_SESSION["email"])){
        $url = "Location: ../index.php";
    }
    else{
        $id = $_GET["idVaga"];
        $interessado = $_GET["email"];

        $query = "SELECT * FROM vagas WHERE idVagas = ?;";
        $stm = $connection->prepare($query);
        $stm->bindParam(1, $id);

        if($stm->execute()){
            while($row = $stm->fetch()){
                $numVaga = $row["numInteressadosVagas"];
                $interessadosVaga = $row["interessadosVagas"];
                print "Deu certo";
            }
        }

        if(strpos($interessadosVaga, $interessado) !== false){
            $numVaga -= 1;
            $interessadosVaga = str_replace($interessado . "/", "", $interessadosVaga);

            $query1 = "UPDATE vagas SET interessadosVagas = ?, numInteressadosVagas = ? WHERE idVagas = ?;";
            $stm1 = $connection->prepare($query1);
            $stm1->bindParam(1, $interessadosVaga);
            $stm1->bindParam(2, $numVaga);
            $stm1->bindParam(3, $id);
        }
        else{
            $numVaga += 1;
            $interessadosVaga = $interessadosVaga . $interessado . "/";
    
            $query1 = "UPDATE vagas SET interessadosVagas = ?, numInteressadosVagas = ? WHERE idVagas = ?;";
            $stm1 = $connection->prepare($query1);
            $stm1->bindParam(1, $interessadosVaga);
            $stm1->bindParam(2, $numVaga);
            $stm1->bindParam(3, $id);

        }

        if($stm1->execute()){
            $url = "Location: ../../index.php";
        }
    }

    header($url);
?>