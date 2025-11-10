<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "proyecto";

$conn = new mysqli($host, $user, $password, $database);
if($conn->connect_error){
    die("Conexión fallida: " . $conn->connect_error);
}


$sql = "SELECT * FROM viajes ORDER BY id DESC";
$result = $conn->query($sql);


$sql1 = "SELECT SUM(bola) AS total_adultos, SUM(boln) AS total_ninos FROM viajes";
$res1 = $conn->query($sql1)->fetch_assoc();
$total_adultos = $res1['total_adultos'] ?? 0;
$total_ninos = $res1['total_ninos'] ?? 0;

$sql2 = "SELECT lugar, COUNT(*) AS cantidad FROM viajes GROUP BY lugar";
$res2 = $conn->query($sql2);
$destinos = [];
$cantidades = [];
while($row = $res2->fetch_assoc()){
    $destinos[] = $row['lugar'];
    $cantidades[] = $row['cantidad'];
}


$sql3 = "SELECT tipo, COUNT(*) AS cantidad FROM viajes GROUP BY tipo";
$res3 = $conn->query($sql3);
$tipos = [];
$tiposCantidad = [];
while($row = $res3->fetch_assoc()){
    $tipos[] = ucfirst($row['tipo']);
    $tiposCantidad[] = $row['cantidad'];
}


$sql4 = "SELECT lugar, SUM(total) AS ingresos FROM viajes GROUP BY lugar";
$res4 = $conn->query($sql4);
$destinosIngresos = [];
$ingresos = [];
while($row = $res4->fetch_assoc()){
    $destinosIngresos[] = $row['lugar'];
    $ingresos[] = $row['ingresos'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consultar Viajes</title>
<style>
body { font-family: Arial, sans-serif; background: #eef2f3; margin:0; padding:0; }
header { background:#0073aa; color:white; padding:20px; text-align:center; }
h1 { margin:0; }
.container { max-width:1000px; margin:30px auto; background:white; padding:20px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
table { width:100%; border-collapse: collapse; margin-top:20px; font-size:14px; }
table, th, td { border:1px solid #ccc; }
th, td { padding:10px; text-align:center; }
th { background:#0073aa; color:white; }
.btn-regresar {
    display: inline-block;
    padding: 10px 20px;
    background: #0073aa;
    color: white;
    font-weight: bold;
    text-decoration: none;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: all 0.3s ease;
    font-size: 14px;
    margin-bottom: 10px;
}
.btn-regresar:hover { background: #005f8d; transform: scale(1.05); }
.btn-accion { padding: 6px 12px; border: none; border-radius:6px; color:white; cursor:pointer; font-weight:bold; font-size:13px; margin:2px; }
.btn-eliminar { background:#e74c3c; }
.btn-eliminar:hover { background:#c0392b; }
.btn-modificar { background:#27ae60; }
.btn-modificar:hover { background:#1e8449; }


.graficas {
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
.grafica {
    width: 45%;
    display: inline-block;
    margin: 2%;
}
canvas { width:100% !important; height:300px !important; }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<header>
  <h1>Consultar Viajes</h1>
</header>

<div style="text-align:center; margin-top:20px;">
    <a href="index.html" class="btn-regresar">← Regresar al inicio</a>
</div>

<div class="container">
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Lugar</th>
            <th>N° Boletos</th>
            <th>Adultos</th>
            <th>Niños</th>
            <th>Hotel</th>
            <th>Tipo</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nombre']}</td>
                        <td>{$row['lugar']}</td>
                        <td>{$row['no_bol']}</td>
                        <td>{$row['bola']}</td>
                        <td>{$row['boln']}</td>
                        <td>{$row['hotel']}</td>
                        <td>{$row['tipo']}</td>
                        <td>$".number_format($row['subtotal'],2)."</td>
                        <td>$".number_format($row['iva'],2)."</td>
                        <td>$".number_format($row['total'],2)."</td>
                        <td>
                            <a class='btn-accion btn-modificar' href='modificar.php?id={$row['id']}'>Modificar</a>
                            <a class='btn-accion btn-eliminar' href='eliminar.php?id={$row['id']}' onclick=\"return confirm('¿Seguro que quieres eliminar este registro?');\">Eliminar</a>
                        </td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='12'>No hay registros disponibles</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>

<div class="graficas">
    <h2 style="text-align:center; color:#0073aa;">Estadísticas Generales</h2>
    <div class="grafica">
        <canvas id="grafica1"></canvas>
    </div>
    <div class="grafica">
        <canvas id="grafica2"></canvas>
    </div>
    <div class="grafica">
        <canvas id="grafica3"></canvas>
    </div>
    <div class="grafica">
        <canvas id="grafica4"></canvas>
    </div>
</div>

<script>
new Chart(document.getElementById("grafica1"), {
    type: 'pie',
    data: {
        labels: ['Adultos', 'Niños'],
        datasets: [{
            data: [<?= $total_adultos ?>, <?= $total_ninos ?>],
            backgroundColor: ['#3498db', '#f39c12']
        }]
    },
    options: { plugins: { title: { display: true, text: 'Adultos vs Niños' } } }
});

new Chart(document.getElementById("grafica2"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($destinos) ?>,
        datasets: [{
            label: 'Viajes por destino',
            data: <?= json_encode($cantidades) ?>,
            backgroundColor: '#2ecc71'
        }]
    },
    options: { plugins: { title: { display: true, text: 'Destinos más populares' } } }
});

new Chart(document.getElementById("grafica3"), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($tipos) ?>,
        datasets: [{
            data: <?= json_encode($tiposCantidad) ?>,
            backgroundColor: ['#9b59b6', '#e67e22']
        }]
    },
    options: { plugins: { title: { display: true, text: 'Tipos de viaje (Sencillo / Redondo)' } } }
});

new Chart(document.getElementById("grafica4"), {
    type: 'bar',
    data: {
        labels: <?= json_encode($destinosIngresos) ?>,
        datasets: [{
            label: 'Ingresos ($)',
            data: <?= json_encode($ingresos) ?>,
            backgroundColor: '#e74c3c'
        }]
    },
    options: {
        plugins: { title: { display: true, text: 'Ingresos por destino' } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
</body>
</html>
