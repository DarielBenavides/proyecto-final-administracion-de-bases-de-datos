<?php
session_start();
include_once("../Controlador/ConexionBD.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php"); // Redirige a la página de inicio de sesión si el usuario no está logueado
    exit();
}

$miConexionBD = new ConexionBD();

try {
    $conexion = $miConexionBD->ObtenerConexion();
    $cedula_cliente = $_SESSION['usuario_id']; 
    $query = "SELECT f.id_factura, f.cedula_cliente, f.nombre_cliente, f.id_pedido, f.importe_total, f.subtotal, f.monto_descuento, f.impuestos, f.monto_comision, f.total_factura, f.fecha_factura
              FROM public.factura f
              INNER JOIN public.pedido p ON f.id_pedido = p.id_pedido
              WHERE f.cedula_cliente = :cedula_cliente";
    $stmt = $conexion->prepare($query);
    $stmt->bindParam(':cedula_cliente', $cedula_cliente);
    $stmt->execute();
    $facturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

 
    $conexion->query("SELECT public.actualizar_facturas_para_cliente('$cedula_cliente');");
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Facturas</title>
    <link rel="stylesheet" href="../Bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Facturas Registradas</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Factura</th>
                    <th>Cédula Cliente</th>
                    <th>Nombre Cliente</th>
                    <th>ID Pedido</th>
                    <th>Importe Total</th>
                    <th>Subtotal</th>
                    <th>Monto Descuento</th>
                    <th>Impuestos</th>
                    <th>Monto Comisión</th>
                    <th>Total de la  Factura</th>
                    <th>Fecha de la  Factura</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($facturas as $factura): ?>
                    <tr>
                        <td><?php echo $factura['id_factura']; ?></td>
                        <td><?php echo $factura['cedula_cliente']; ?></td>
                        <td><?php echo $factura['nombre_cliente']; ?></td>
                        <td><?php echo $factura['id_pedido']; ?></td>
                        <td><?php echo $factura['importe_total']; ?></td>
                        <td><?php echo $factura['subtotal']; ?></td>
                        <td><?php echo $factura['monto_descuento']; ?></td>
                        <td><?php echo $factura['impuestos']; ?></td>
                        <td><?php echo $factura['monto_comision']; ?></td>
                        <td><?php echo $factura['total_factura']; ?></td>
                        <td><?php echo $factura['fecha_factura']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>