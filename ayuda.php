<?php 
$nombre = $_POST['nombre'] ?? ''; 
$lugar = $_POST['lugar'] ?? ''; 

$totalBoletos = (int)($_POST['adultos'] ?? 0); 
$llevaNinos = $_POST['llevaNinos'] ?? 'no';
$ninos = ($llevaNinos === 'si') ? (int)($_POST['ninos'] ?? 0) : 0;

if ($ninos > $totalBoletos) {
    $ninos = $totalBoletos; 
}
$adultos = $totalBoletos - $ninos;

if ($ninos <= 0) {
    $ninos = 0;
    $adultos = $totalBoletos;
}

$hotelInfo = $_POST['hotel'] ?? ''; 
$numDias = (int)($_POST['numDias'] ?? 1); 
$tipo = $_POST['tipo'] ?? 'sencillo';  

list($hotel, $costoHotelDia) = explode('|', $hotelInfo); 
$costoHotelDia = (float)$costoHotelDia;  

$imagenesLugares = [     
    "París" => "https://cdn.pixabay.com/photo/2017/08/09/09/43/eiffel-tower-2613935_1280.jpg",     
    "Nueva York" => "https://th.bing.com/th/id/R.e84346a0c6073686c1a1fda169ef971f?rik=XIIrmxDpIrOAWQ&pid=ImgRaw&r=0",     
    "Machu Picchu" => "https://tse3.mm.bing.net/th/id/OIP.-zEaH67LbWFVALrtODYD5AHaE8?rs=1&pid=ImgDetMain&o=7&rm=3",     
    "Cancún" => "https://eb3k7ewioxo.exactdn.com/wp-content/uploads/2021/06/Isla-Mujeres-1.jpeg",     
    "Tokio" => "https://tse1.mm.bing.net/th/id/OIP._nRQ9CLWg5_XdtBeCHxsuQHaLH?rs=1&pid=ImgDetMain&o=7&rm=3",     
    "Dubái" => "https://jooinn.com/images/burj-khalifa-skyscraper-in-dubai.jpg",     
    "Roma" => "https://tse3.mm.bing.net/th/id/OIP.ZIulcU0nfsmjAOz4J-yLSAHaD_?rs=1&pid=ImgDetMain&o=7&rm=3",     
    "Río de Janeiro" => "https://th.bing.com/th/id/R.3c42f637457c55c26293f8e3084c357f?rik=o07TpK%2f2uDHEQQ&pid=ImgRaw&r=0",
    "Rusia" => "https://tse4.mm.bing.net/th/id/OIP.xFL1l1mfqpLAn5cueshkdQHaEK?rs=1&pid=ImgDetMain&o=7&rm=3",
    "Gran Bretaña" => "https://tse4.mm.bing.net/th/id/OIP.LN0NqGcE6eG7igLoKMu-7gHaEK?rs=1&pid=ImgDetMain&o=7&rm=3" 
]; 
$imgLugar = $imagenesLugares[$lugar] ?? "";  

$preciosBoletos = [
    "París" => 4000,
    "Nueva York" => 5000,
    "Machu Picchu" => 2000,
    "Cancún" => 9000,
    "Tokio" => 8000,
    "Dubái" => 2200,
    "Roma" => 4600,
    "Río de Janeiro" => 3000,
    "Rusia" => 4890,
    "Gran Bretaña" => 7000
];

$precioBoleto = $preciosBoletos[$lugar] ?? 0;

$precioAdulto = $precioBoleto;
$precioNino = $precioBoleto * 0.93; 

$subtotalAdultos = $adultos * $precioAdulto; 
$subtotalNinos = $ninos * $precioNino;  

$subtotalHotel = $costoHotelDia * $numDias; 

if($tipo === 'sencillo') {     
    $precioViaje = 210; 
} else {      
    $precioViaje = 320 * 0.88; 
} 

$subtotal = $subtotalAdultos + $subtotalNinos + $subtotalHotel + $precioViaje;  
$iva = $subtotal * 0.16; 
$total = $subtotal + $iva;  

$host = "localhost";  
$user = "root";       
$pass = "";          
$db = "proyecto";  

$conexion = new mysqli($host, $user, $pass, $db); 
if($conexion->connect_error){     
    die("Error de conexión: " . $conexion->connect_error); 
}   

$stmt = $conexion->prepare("INSERT INTO viajes (nombre, lugar, no_bol, bola, boln, hotel, tipo, total, iva, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"); 
$stmt->bind_param("ssiiissddd",     
    $nombre,     
    $lugar,     
    $totalBoletos,     
    $adultos,     
    $ninos,     
    $hotel,     
    $tipo,     
    $total,     
    $iva,     
    $subtotal 
); 
$stmt->execute(); 
$stmt->close(); 
$conexion->close(); 
?>  

<!DOCTYPE html> 
<html lang="es"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1"> 
<title>Ticket de Viaje</title> 
<style>  
  body { font-family: 'Courier New', monospace; background: #f9f9f9; margin:0; padding:0; }  
  header { background:#48a9e6; color:white; padding:15px; text-align:center; }  
  header img.logo { width:120px; border-radius:8px; margin-bottom:8px; }
  .ticket { 
    max-width:400px; 
    margin:20px auto; 
    background:white; 
    padding: 15px;
    border-radius: 8px;
  }  
  img.lugar { width:100%; border-radius:6px; margin-top:10px; }  
  .btn-regresar { display:block; text-align:center; width:200px; margin:15px auto; padding:10px; background:#48a9e6; color:white; text-decoration:none; border-radius:6px; }  
  .btn-regresar:hover { background:#2e86c1; }  
</style> 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
</head> 
<body>  

<header>   
  <img class="logo" src="https://img.freepik.com/vector-gratis/fondo-dia-mundial-turismo-mundo-monumentos_23-2147913760.jpg?w=740&q=80" alt="Logotipo Agencia de Viajes">
  <h1>Agencia de Viajes</h1> 
  <p>Ticket de Reserva</p>
</header>  

<div class="ticket" id="resumen"> 
  <h2><?php echo htmlspecialchars($nombre); ?></h2>
  <h3>Destino: <?php echo htmlspecialchars($lugar); ?></h3>
  <?php if($imgLugar) echo "<img src='$imgLugar' alt='$lugar' class='lugar'>"; ?>

  <hr>
  <div>Número total de boletos: <?php echo $totalBoletos; ?></div>
  <div>Adultos: <?php echo $adultos; ?> ($<?php echo number_format($precioAdulto, 2); ?> c/u)</div>
  <div>Niños: <?php echo $ninos; ?> ($<?php echo number_format($precioNino, 2); ?> c/u)</div>
  <div>Hotel: <?php echo htmlspecialchars($hotel); ?> - $<?php echo number_format($costoHotelDia,2); ?> por noche</div>
  <div>Tipo de viaje: <?php echo ucfirst($tipo); ?> ($<?php echo number_format($precioViaje,2); ?>)</div>
  <div>Número de noches: <?php echo $numDias; ?></div>
  <hr>
  <div>Subtotal: $<?php echo number_format($subtotal,2); ?></div>
  <div>IVA (16%): $<?php echo number_format($iva,2); ?></div>
  <div style="font-size:16px; font-weight:bold;"> Total a pagar: $<?php echo number_format($total,2); ?></div>
  <hr>
  <p style="text-align:center; font-size:13px;">Gracias por reservar con nosotros</p>
</div>

<div style="text-align:center;">
  <button id="btnPDF" class="btn-regresar" style="background:#28a745;">Generar Ticket PDF</button>
  <a href="index.html" class="btn-regresar">← Regresar al inicio</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
document.getElementById("btnPDF").addEventListener("click", async () => {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF("p", "pt", "a4");

  const elemento = document.getElementById("resumen");
  const canvas = await html2canvas(elemento, { scale: 2 });
  const imgData = canvas.toDataURL("image/png");
  const imgWidth = 400;
  const imgHeight = (canvas.height * imgWidth) / canvas.width;

  doc.text("Ticket de Reserva de Viaje", 150, 30);
  doc.addImage(imgData, "PNG", 100, 50, imgWidth, imgHeight);
  doc.text("¡Gracias por su compra!", 180, imgHeight + 80);
  doc.save("Ticket_<?php echo preg_replace('/\s+/', '_', $nombre); ?>.pdf");
});
</script>
</body> 
</html>
