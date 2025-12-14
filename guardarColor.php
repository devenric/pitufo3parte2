<?php
session_start();
if (isset($_POST['color'])) {
    $_SESSION['color']= $_POST['color'];

}
header("Location: index.php");


//igualar var sesion a valor post
exit();
