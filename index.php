<?php
// 🔌 CONEXIÓN
$conn = new mysqli("localhost", "root", "", "sistema_nomina");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 💰 AGUINALDO
$aguinaldo = "";
if(isset($_GET['aguinaldo'])){
    $id = $_GET['aguinaldo'];

    $sql = "SELECT SUM(salario_reportado) as total 
            FROM salarios WHERE id_empleado = $id";

    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    $aguinaldo = "₡" . number_format($row['total']/12,2);
}

// 🌴 VACACIONES
$mensajeVacaciones = "";
if(isset($_POST['empleado'])){
    $id = $_POST['empleado'];

    $sql = "SELECT * FROM empleados WHERE id = $id";
    $result = $conn->query($sql);
    $emp = $result->fetch_assoc();

    $fecha_ingreso = new DateTime($emp['fecha_ingreso']);
    $hoy = new DateTime();

    $diff = $fecha_ingreso->diff($hoy);
    $meses = ($diff->y * 12) + $diff->m;

    $mensajeVacaciones = "Empleado: ".$emp['nombre']." ".$emp['apellido'].
                         " | Días: ".$meses;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SGC</title>
</head>
<body>

<h2>Lista de Empleados</h2>

<table border="1">
<tr>
    <th>Nombre</th>
    <th>Apellido</th>
    <th>Aguinaldo</th>
</tr>

<?php
$sql = "SELECT * FROM empleados LIMIT 10";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['nombre']}</td>
        <td>{$row['apellido']}</td>
        <td>
            <a href='?aguinaldo={$row['id']}'>Calcular</a>
        </td>
    </tr>";
}
?>
</table>

<?php if($aguinaldo != ""){ ?>
    <h3>Aguinaldo: <?php echo $aguinaldo; ?></h3>
<?php } ?>

<hr>

<h2>Solicitar Vacaciones</h2>

<form method="POST">
    <select name="empleado">
        <?php
        $res = $conn->query("SELECT * FROM empleados");
        while($e = $res->fetch_assoc()){
            echo "<option value='{$e['id']}'>
                    {$e['nombre']} {$e['apellido']}
                  </option>";
        }
        ?>
    </select>

    <button type="submit">Calcular</button>
</form>

<?php if($mensajeVacaciones != ""){ ?>
    <h3><?php echo $mensajeVacaciones; ?></h3>
<?php } ?>

</body>
</html>