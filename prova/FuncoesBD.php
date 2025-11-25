<?php

function conectarBD(){
    $servidor ="localhost";
    $usuario = "root";
    $senha = "";
    $banco = "prova";
    $con = mysqli_connect($servidor, $usuario, $senha, $banco);
    if ($con){
        return $con;
    }else{
        echo"Erro ao conectar ao banco";
        return null;
    }
}
function inserirjogo($Nome, $PrecoOriginal, $PrecoPromocional) {
    $con = conectarBD();

    $sql = "INSERT INTO jogos (Nome, PrecoOriginal, PrecoPromocional) VALUES ('$Nome', '$PrecoOriginal', '$PrecoPromocional')";
    mysqli_query($con, $sql);

        

    }


?>