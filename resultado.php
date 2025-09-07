<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados</title>
</head>
<body>
    <h2>Resultado do Aluno</h2>

<?php
if ($_SERVER["REQUEST_METHOD"]  == "POST")  {

    $nome = $_POST["nome"];
    $matricula = $_POST["matricula"];
    $nota1 = floatval($_POST["nota1"]);
    $nota2 = floatval($_POST["nota2"]);

    $media = ($nota1 + $nota2) / 2;

    if ($media >= 7){

        $status = "Aprovado";
    }
    elseif ($media >= 4){
        
        $status = "Prova final";
    }
    else {

        $status = "Reprovado";
    }

    echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Matrícula:</strong> $matricula</p>";
        echo "<p><strong>Média:</strong> " . number_format($media, 2, ',', '.') . "</p>";
        echo "<p><strong>Status:</strong> $status</p>";
    } else {
        echo "<p>Nenhum dado recebido.</p>";
    }
    echo "
    <a href='formulario.html'>Voltar</a>";
?>