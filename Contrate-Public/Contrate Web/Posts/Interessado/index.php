<?php
    include_once "../../Conexao/db.php";

    $idAlvo = $_GET["idAlvo"];
    $acao = $_GET["acao"];
    $id = $_GET["idPost"];
    $emailUser = $_GET["emailUser"];

    if(isset($idAlvo)){
        $url = "Location: ../VerPerfil/?id=$idAlvo";

    }
    else{
        $url = "Location: ../../";
    }
    

    if($acao == 0){
        
        $query = "SELECT nomeInteressadoPost, numInteressadoPost FROM posts 
        WHERE idPost = ?;";
    
        $stm = $connection->prepare($query);
        $stm->bindParam(1, $id);
    
        if($stm->execute()){
            while($row = $stm->fetch()) {
                
                $nomeInteressado = $row["nomeInteressadoPost"];
                $numInteressado = $row["numInteressadoPost"];
    
                $nomeInteressado = $nomeInteressado . $emailUser . "/";
                $numInteressado += 1;
    
                $query1 = "UPDATE posts SET nomeInteressadoPost = ?, numInteressadoPost = ? 
                WHERE idPost = ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $nomeInteressado);
                $stm1->bindParam(2, $numInteressado);
                $stm1->bindParam(3, $id);
                
                $stm1->execute();
            }
        }

    }
    else{
        $query = "SELECT nomeInteressadoPost, numInteressadoPost FROM posts 
        WHERE idPost = ?;";

        $stm = $connection->prepare($query);
        $stm->bindParam(1, $id);

        if($stm->execute()){
            while($row = $stm->fetch()) {
            
                $nomeInteressado = $row["nomeInteressadoPost"];
                $numInteressado = $row["numInteressadoPost"];

            }

                $nomeInteressado = str_replace($emailUser . "/", "", $nomeInteressado);
                $numInteressado -= 1;

                $query1 = "UPDATE posts SET nomeInteressadoPost = ?, numInteressadoPost = ? 
                WHERE idPost = ?;";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $nomeInteressado);
                $stm1->bindParam(2, $numInteressado);
                $stm1->bindParam(3, $id);
            
                $stm1->execute();
        }
    }

    header($url);
