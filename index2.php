<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
       <?php
        $nota = 3;

        if($nota < 5 && $nota > 0){
            echo ("<h1>Tu nota es insuficiente</h1>");
        {elseif($nota >= 5 && &nota < 6)}
           echo ("<h1>Tu nota es suficiente</h1>");
        {elseif($nota >= 6 && &nota < 7)}
           echo ("<h1>Tu nota es buena</h1>");
        {elseif($nota >= 7 && &nota < 9)}
           echo ("<h1>Tu nota es notable</h1>");
        {elseif($nota >= 9 && &nota < 10)}
           echo ("<h1>Tu nota es excelente/h1>");
        {elseif($nota == 10)}
           echo ("<h1>Tu nota es sobresaliente</h1>");
        }
</body>
</html>