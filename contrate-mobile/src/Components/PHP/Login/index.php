<?php
include_once "../Connection/index.php";

$dados = json_decode(file_get_contents("php://input", true));

$email = $dados->email;

$senha = $dados->senha;
$senhaHash = hash('sha256', $senha);

$horaAtual = new DateTime();
$horaAtual = $horaAtual->format('Y-m-d H:i:s');

$query = "SELECT idUser, tipoUser, senhaUser FROM user WHERE emailUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $id = $row["idUser"];
        $tipo = $row["tipoUser"];
        $senhaBD = $row["senhaUser"];
    }

    if ($senhaHash === $senhaBD) {
        $trueFalse = true;

        $query1 = "INSERT INTO login(idUserLogin, tipoLogin, horaLogin) VALUES(?,?,?);";
        $stm1 = $connection->prepare($query1);
        $stm1->bindParam(1, $id);
        $stm1->bindParam(2, $tipo);
        $stm1->bindParam(3, $horaAtual);

        $stm1->execute();
    } else {
        $trueFalse = false;
    }
} else {
    $trueFalse = false;
}

if ($trueFalse) {
    $passwordVerified = [
        "password" => $trueFalse,
        "email" => $email,
        "tipo" => $tipo
    ];
} else {
    $passwordVerified = ["password" => $trueFalse];
}

print json_encode($passwordVerified);
?>