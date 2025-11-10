<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'proyecto';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$id = $_GET['id'] ?? 0;
$id = (int)$id;

$row = [];
if ($id > 0) {
    $res = $conn->query("SELECT * FROM viajes WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
    } else {
        die("No se encontró el registro.");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $lugar = $_POST['lugar'] ?? '';
    $adultos = (int)($_POST['adultos'] ?? 0);
    $ninos = (int)($_POST['ninos'] ?? 0);
    $hotelInfo = $_POST['hotel'] ?? '';
    $numDias = (int)($_POST['numDias'] ?? 1);
    $tipo = $_POST['tipo'] ?? '';

    list($hotel, $costoHotelDia) = explode('|', $hotelInfo);
    $costoHotelDia = (float)$costoHotelDia;

    $precioAdulto = 100;
    $precioNino = 100 * 0.93;

    $subtotalAdultos = $adultos * $precioAdulto;
    $subtotalNinos = $ninos * $precioNino;
    $subtotalHotel = $costoHotelDia * $numDias;
    $subtotalViaje = $tipo === 'sencillo' ? 210 : 320 * 0.88;

    $subtotal = $subtotalAdultos + $subtotalNinos + $subtotalHotel + $subtotalViaje;
    $iva = $subtotal * 0.16;
    $total = $subtotal + $iva;

    $total_personas = $adultos + $ninos;

    $stmt = $conn->prepare("UPDATE viajes SET nombre=?, lugar=?, no_bol=?, bola=?, boln=?, hotel=?, tipo=?, subtotal=?, iva=?, total=? WHERE id=?");
    $stmt->bind_param(
        "ssiisssdddi",
        $nombre,
        $lugar,
        $total_personas,
        $adultos,
        $ninos,
        $hotel,
        $tipo,
        $subtotal,
        $iva,
        $total,
        $id
    );
    $stmt->execute();
    $stmt->close();

    header("Location: consultar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Modificar Viaje</title>
<style>
body { font-family: Arial, sans-serif; margin:20px; }
h1 { text-align:center; }
form { max-width:500px; margin:0 auto; display:flex; flex-direction:column; gap:10px; }
label { font-weight:bold; }
input, select { padding:8px; font-size:14px; width:100%; }
.btn { padding:10px; background:#0073aa; color:white; border:none; cursor:pointer; margin-top:10px; border-radius:5px; }
.btn:hover { background:#005f8d; }
.btn-regresar { display:block; text-align:center; margin-bottom:20px; text-decoration:none; color:#0073aa; font-weight:bold; }
</style>
</head>
<body>

<a href="consultar.php" class="btn-regresar">← Regresar a Consultar</a>
<h1>Modificar Viaje</h1>

<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($row['nombre']); ?>" required />

    <label>Lugar:</label>
    <select id="lugarSelect" name="lugar" required>
        <option value="">Selecciona un destino</option>
        <option value="París" <?php if($row['lugar']=="París") echo "selected"; ?>>París, Francia(4000)</option>
        <option value="Nueva York" <?php if($row['lugar']=="Nueva York") echo "selected"; ?>>Nueva York, EE. UU.(5000)</option>
        <option value="Machu Picchu" <?php if($row['lugar']=="Machu Picchu") echo "selected"; ?>>Machu Picchu, Perú(2000)</option>
        <option value="Cancún" <?php if($row['lugar']=="Cancún") echo "selected"; ?>>Cancún, México(9000)</option>
        <option value="Tokio" <?php if($row['lugar']=="Tokio") echo "selected"; ?>>Tokio, Japón(8000)</option>
        <option value="Dubái" <?php if($row['lugar']=="Dubái") echo "selected"; ?>>Dubái, Emiratos Árabes(2200)</option>
        <option value="Roma" <?php if($row['lugar']=="Roma") echo "selected"; ?>>Roma, Italia(4600)</option>
        <option value="Río de Janeiro" <?php if($row['lugar']=="Río de Janeiro") echo "selected"; ?>>Río de Janeiro, Brasil(3000)</option>
         <option value="Roma" <?php if($row['lugar']=="Roma") echo "selected"; ?>>Moscù, Rusia(4890)</option>
          <option value="Gran Bretaña" <?php if($row['lugar']=="Gran Bretaña") echo "selected"; ?>>Gran Bretaña, Londres(7000)</option>
    </select>

    <label>Número de adultos:($100)</label>
    <input type="number" id="adultos" name="adultos" min="1" value="<?php echo $row['bola']; ?>" required />

    <div id="seccionNinos" style="display:none;">
        <label>¿Llevas niños?</label>
        <select id="llevaNinos" name="llevaNinos">
            <option value="no">No</option>
            <option value="si">Sí</option>
        </select>

        <div id="campoNinos" style="display:none;">
            <label>¿Cuántos niños?</label>
            <input type="number" id="ninos" name="ninos" min="0" value="<?php echo $row['boln']; ?>" />
        </div>
    </div>

    <label>Hotel:</label>
    <select id="hotelSelect" name="hotel" required>
        <option value="">Selecciona un hotel</option>
    </select>

    <label>Número de noches:</label>
    <input type="number" id="numDias" name="numDias" min="1" value="1" required />

    <label>Tipo de viaje:</label>
    <select id="tipoSelect" name="tipo" required>
        <option value="sencillo" <?php if($row['tipo']=="sencillo") echo "selected"; ?>>Sencillo($210)</option>
        <option value="redondo" <?php if($row['tipo']=="redondo") echo "selected"; ?>>Redondo ($320 con un 12% descuento)</option>
    </select>

    <button type="submit" class="btn">Actualizar</button>
</form>

<script>

  const adultosInput = document.getElementById('adultos');
  const seccionNinos = document.getElementById('seccionNinos');
  const llevaNinosSelect = document.getElementById('llevaNinos');
  const campoNinos = document.getElementById('campoNinos');

  adultosInput.addEventListener('input', () => {
    const adultos = parseInt(adultosInput.value) || 0;
    seccionNinos.style.display = adultos > 1 ? 'block' : 'none';
    if (adultos <= 1) campoNinos.style.display = 'none';
  });

  llevaNinosSelect.addEventListener('change', () => {
    campoNinos.style.display = llevaNinosSelect.value === 'si' ? 'block' : 'none';
  });

  const hotelSelect = document.getElementById('hotelSelect');
  const lugarSelect = document.getElementById('lugarSelect');

  const hotelesPorPais = {
    "París": [
      { nombre: "Hotel du Vieux Marais", precio: 1500 },
      { nombre: "Le Negresco", precio: 2000 },
      { nombre: "Four Seasons Hotel George V Paris", precio: 2500 }
    ],
    "Nueva York": [
      { nombre: "The Plaza Hotel", precio: 1800 },
      { nombre: "The Ritz-Carlton", precio: 2200 },
      { nombre: "Waldorf Astoria", precio: 3000 }
    ],
    "Machu Picchu": [
      { nombre: "Belmond Sanctuary Lodge", precio: 1200 },
      { nombre: "Inkaterra Machu Picchu Pueblo Hotel", precio: 1700 },
      { nombre: "Sumaq Machu Picchu Hotel", precio: 2100 }
    ],
    "Cancún": [
      { nombre: "Moon Palace Cancún", precio: 1300 },
      { nombre: "The Ritz-Carlton Cancún", precio: 1800 },
      { nombre: "Hyatt Ziva Cancún", precio: 2200 }
    ],
    "Tokio": [
      { nombre: "The Peninsula Tokyo", precio: 2000 },
      { nombre: "Park Hyatt Tokyo", precio: 2500 },
      { nombre: "Mandarin Oriental Tokyo", precio: 3000 }
    ],
    "Dubái": [
      { nombre: "Burj Al Arab Jumeirah", precio: 3000 },
      { nombre: "Atlantis The Palm", precio: 4000 },
      { nombre: "Armani Hotel Dubai", precio: 5000 }
    ],
    "Roma": [
      { nombre: "Hotel de Russie", precio: 1800 },
      { nombre: "Hassler Roma", precio: 2300 },
      { nombre: "The St. Regis Rome", precio: 2800 }
    ],
    "Río de Janeiro": [
      { nombre: "Copacabana Palace", precio: 1400 },
      { nombre: "Hotel Fasano Rio de Janeiro", precio: 1900 },
      { nombre: "Emiliano Rio", precio: 2400 }
    ],
        "Rusia": [
      { nombre: "The Ritz-Carlton Moscow", precio: 1400 },
      { nombre: "Belmond Grand Hotel Europe", precio: 2400 }
    ],
        "Gran Bretaña": [
      { nombre: "The Savoy", precio: 1400 },
      { nombre: "The Ritz London", precio: 1900 },
      { nombre: "Claridge’s", precio: 2400 }
    ]
  };

  lugarSelect.addEventListener('change', () => {
    const pais = lugarSelect.value;
    hotelSelect.innerHTML = '<option value="">Selecciona un hotel</option>';
    if (hotelesPorPais[pais]) {
      hotelesPorPais[pais].forEach(h => {
        const option = document.createElement('option');
        option.value = `${h.nombre}|${h.precio}`;
        option.textContent = h.nombre;
        hotelSelect.appendChild(option);
      });
    }
  });

  if (lugarSelect.value) {
    lugarSelect.dispatchEvent(new Event('change'));
    const currentHotel = "<?php echo $row['hotel']; ?>";
    for (let i=0;i<hotelSelect.options.length;i++) {
      if (hotelSelect.options[i].value.startsWith(currentHotel+"|")) {
        hotelSelect.selectedIndex = i;
        break;
      }
    }
  }
</script>

</body>
</html>
