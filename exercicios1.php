<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>exercicios php</h1>

<form action="">

<p>
Digite seu nome<br>
<input type="text" name="cliente">
</p>

<p>
    digite seu sexo <br>
    <input type="radio" name="sexo" value="f">feminino <br>
    <input type="radio" name="sexo" value="m">masculino <br>
</p>

<p>
    digite o valor da compra<br>
    <input type="text" name="valorcompra">
</p>

<p>
    <input type="submit" value="calcular">
</p>


<?php 
    if(isset($_REQUEST["calcular"])){
       
        $sexo = $_REQUEST["feminino"];
        $sexo = $_REQUEST["masculino"];

        echo "<br>Nome do aluno: $cliente";
        echo "<p>Curso escolhido foi: $feminino";
        echo "<p>Periodo escolhido foi: $masculino";

    }
    ?>
</form>
</body>
</html>