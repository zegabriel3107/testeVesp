<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>Questão 1</h1>
    <form action="q1.php" name="form">
        Temperatura
        <input type="text" name="temperatura" id="">
        <input type="submit" name="enviar">
    </form>
<?php
 
//divisão das temperaturas
$temperatura = $_POST["temperatura"];
    If( $temperatura <= 35.0){
        return "hipotermia";
    } else if ($temperatura == 36.0 ||  $temperatura <= 37.2 ){
        return "Normal";
    }else if ($temperatura == 37.3 || $temperatura == 37.7 ){
        return "Atenção";
    }else if($temperatura == 37.38 || $temperatura == 38.9){
        return "febre";
    }else if($temperatura == 39.0 || $temperatura == 39.9){
        return "febre alta";
    }else if($temperatura >= 40.0){
        return "Vai morrer mininu";
    }  
?>