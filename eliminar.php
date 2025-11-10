<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "proyecto";

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error){
    die("Conexión fallida: " . $conn->connect_error);
}

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];
    $sql = "DELETE FROM viajes WHERE id=$id";
    $conn->query($sql);
}

$conn->close();
header("Location: consultar.php");
exit;
?>
