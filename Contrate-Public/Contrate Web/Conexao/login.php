<?php
    include_once "db.php";

    session_start();

    $email = $_POST["user"];
    $senha = $_POST["senha"];

    $senhaHash = hash('sha256', $senha);

    $url = "Location: ../Login/index.php";

    $query = "SELECT idUser, tipoUser, senhaUser FROM user WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $email);
    
    if($stm->execute()){

        while($row = $stm->fetch()){
            $id = $row["idUser"];
            $tipo = $row["tipoUser"];
            $senhaBD = $row["senhaUser"];

            if($senhaHash === $senhaBD){

                $url = "Location: ../index.php";
                $_SESSION["email"] = $email;

                $data = new DateTime();
                $data = $data->format('Y-m-d H:i:s');

                $query1 = "INSERT INTO login(idUserLogin, tipoLogin, horaLogin) VALUES(?,?,?);";
                $stm1 = $connection->prepare($query1);
                $stm1->bindParam(1, $id);
                $stm1->bindParam(2, $tipo);
                $stm1->bindParam(3, $data);

                $stm1->execute();
            
            } else{
                $url= "Location: ../Login/index.php";
            }
        }
    } else{
        $url = "Location: ../Login/index.php";
    }
    header($url);
?>