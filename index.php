<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    body{
        background-color:<?php echo $_SESSION['color'];?>;
    }
    </style>
</head>
<body>
    <form method ="POST" action="guardarColor.php">
        <input type="color" name="color">
        <input type="submit">
    </form>
    <a href="pagina2.php">Página 2</a> 
    <?php
    if (isset($_SESSION['color'])) {
    $color = $_SESSION['color'];
        echo "el color actual es: ". $color;
    }else{
        echo "no hay colores seleccionados";
    }
?>
</body>
</html>