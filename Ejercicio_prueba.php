<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba</title>
</head>
<body>
     <form method="GET" action="Ejercicio_prueba.php">
        <span>
            Dime el primer numero
    </span>
 
     <input type="number" name="num1" id="">
     <br>
     <span>
            Dime el segundo numero
    </span>
     <input type="number" name="num2" id="">
   <br>
     <input type="submit" value="enviar" name="enviar">
 
  </form>
  <?php
     if(isset($_GET["enviar"])){
        $num1 = $_GET["num1"];
        $num2 = $_GET["num2"];
 
        echo("el primer numero es: $num1 <br>");
        echo("el segundo numero es: $num2 <br>");
 
        $suma = $num1 + $num2;
        $mult = $num1 * $num2;
        if($num1 >= $num2){
            $resta = $num1 -$num2;
            $div = $num1 / $num2;
        }else{  
            $resta = $num2 - $num1;
            $div = $num2 / $num1;
            }
 
        echo("suma:$suma<br>");
       
        echo("resta:$resta<br>");
   
        echo("multiplicacion:$mult<br>");
       
        echo("division:$div<br>");
     }
?>
</body>
</html>