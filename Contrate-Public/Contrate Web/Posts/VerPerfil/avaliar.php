<?php   
    include_once "../../Conexao/db.php";
    session_start();
    
    if(isset($_SESSION["email"])){
        $user = $_SESSION["email"];
    }
    else{
        $url = "../../Login/index.php";
    }

    $nota = $_GET["nota"];
    $idEmp = $_GET["empresa"];

    $query = "SELECT user.emailUser, empresa.avaliacaoEmpresa, empresa.numAvaliacaoEmpresa, 
    empresa.emailAvaliacaoEmpresa FROM user, empresa WHERE empresa.idUserEmpresa = ? 
    AND user.idUser = ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $idEmp);
    $stm->bindParam(2, $idEmp);

    if($stm->execute()){
        $url = "Location: ../../../index.php";

        while($row = $stm->fetch()){
            $emailEmp = $row["emailUser"];
            $avaliacao = $row["avaliacaoEmpresa"];
            $numAva = $row["numAvaliacaoEmpresa"];
            $emailAva = $row["emailAvaliacaoEmpresa"];
        }

        $posicao = strpos($emailAva, $user);
        
        if($numAva === null){
            $numAva = 0;
        }

        if($nota < 5 && $avaliacao !=  0){
            switch($nota){
                case 1:
                    $nota = -4;
                break;
                case 2:
                    $nota = -3;
                break;
                case 3:
                    $nota = -2;
                break;
                case 4:
                    $nota = -1;
                break;
            }
        }
        
        if($posicao === false){
            $emailAva = $emailAva . $user . "/";
            $numDivid = $numAva + 1;
            $nota = ($avaliacao + $nota) / $numDivid;
        }
        else{
            $numDivid = $numAva;
            $nota = ($avaliacao + $nota) / $numAva;
        }

        if($nota > 5){
            $nota = 5;
        }
        else if($nota < 0){
            $nota = 0;
        }

        $query1 = "UPDATE empresa SET avaliacaoEmpresa = ?, numAvaliacaoEmpresa = ?, 
        emailAvaliacaoEmpresa = ? WHERE idUserEmpresa = ?;";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $nota);
        $stm1->bindParam(2, $numDivid);
        $stm1->bindParam(3, $emailAva);
        $stm1->bindParam(4, $idEmp);
        
        if($stm1->execute()){
            $url = "Location: ../index.php/?email=$emailEmp";
        }
        else{
            print "<h2>Erro!</h2>";
        }

        header($url);

        //Os nomes devem ser alvos junto as notas, exemplo: joaoh2915@gmail.com-3 que ai vc pega o ultimo char e compara com a nota(nova ou não)
    }
?>