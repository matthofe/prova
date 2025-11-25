<?php
require "FuncoesBD.php";

if (isset($_POST["Nome"]) && isset($_POST["PrecoOriginal"]) && isset($_POST["PrecoPromocional"])){

    $Nome = $_POST["Nome"];
    $PrecoOriginal = $_POST["PrecoOriginal"];
    $PrecoPromocional = $_POST["PrecoPromocional"];

    inserirjogo($Nome, $PrecoOriginal, $PrecoPromocional);

    echo"Casdastro Realizado com sucesso";
}
else{
    echo"Preencha todos o campos";
}


?>