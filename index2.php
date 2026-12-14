<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="GET" action="index2.php">
    <input type="number" name="nota" id="">
    <input type="submit" value="enviar" name="enviar">
</form>
     <?php
        $nota = $_GET["nota"];
       
        if($nota < 5){
            echo("Tu nota es insufuciente");
        }elseif($nota >= 5 && $nota < 6){
            echo("Tu nota es suficiente");

        }elseif($nota >= 6 && $nota < 7){
            echo("Tu nota es buena");
        }elseif($nota >= 7 && $nota < 8){
            echo("Tu nota es muy buena");
        }elseif($nota >= 8 && $nota < 9){
            echo("Tu nota es notable");
        }elseif($nota >= 9 && $nota < 10){
            echo("Tu nota es excelente");
        }elseif($nota == 10){
            echo("Tu nota es sobresaliente");
        }else{
             echo("El dato que me has dado es incorrecto tiene que ser un numero de 1 a 10");
        }
     ?>
</body>
</html>
 