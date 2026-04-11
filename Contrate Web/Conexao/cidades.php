<?php
    include_once "db.php";

    $id = $_GET["idEstado"];

    $query = "SELECT nomeCidade FROM cidades WHERE idEstado = ? ORDER BY nomeCidade ASC;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $id);

    if($stm->execute()){
        print "<select>";
        while($row = $stm->fetch()){
            $idCidade = $row["idCidade"];
            $nomeCidade = $row["nomeCidade"];

            print "<option>$nomeCidade</option>";
        }
        
        print "</select>";
    }
?>