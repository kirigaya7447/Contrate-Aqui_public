<?php
include_once "../../Connection/index.php";

$dadosRecebidos = json_decode(file_get_contents("php://input", true));

$texto = $dadosRecebidos->texto;
$nomeImagem = $dadosRecebidos->nomeImagem;
$email = $dadosRecebidos->email;
$tipo = $dadosRecebidos->tipo;

$data = date("Y-m-d H:i:s");
$numInteressado = 0;
$finalizado = "Não";
$apagado = "Não";

$sucesso = [];

switch ($tipo) {
  case "Colaborador":
    $publico = "Empresa";
    break;
  case "Empresa":
    $publico = "Colaborador";
    break;
}

$query = "SELECT idUser FROM user WHERE emailUser LIKE ? AND tipoUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);
$stm->bindParam(2, $tipo);

if ($stm->execute()) {
  while ($row = $stm->fetch()) {
    $id = $row["idUser"];

    $query1 = "INSERT INTO posts(idUserPost, dataPost, textoPost, numInteressadoPost, finalizadoPost, 
        imagemPost, publicoPost, apagadoPost) VALUES(?,?,?,?,?,?,?,?);";
    $stm1 = $connection->prepare($query1);
    $stm1->bindParam(1, $id);
    $stm1->bindParam(2, $data);
    $stm1->bindParam(3, $texto);
    $stm1->bindParam(4, $numInteressado);
    $stm1->bindParam(5, $finalizado);
    $stm1->bindParam(6, $nomeImagem);
    $stm1->bindParam(7, $publico);
    $stm1->bindParam(8, $apagado);

    if($stm1->execute()){
      $sucesso = ["enviado" => true];
      print json_encode($sucesso);
    }
    else{$sucesso = ["enviado" => false];
      print json_encode($sucesso);
    }
  }
}
?>