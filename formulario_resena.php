<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $producto_id = intval($_POST['producto_id']);
    $usuario = htmlspecialchars(trim($_POST['usuario']));
    $comentario = htmlspecialchars(trim($_POST['comentario']));
    $calificacion = intval($_POST['calificacion']);

    // Conexión a Oracle
    $conn = oci_connect("TIENDA", "extremo7", "//localhost:1521/XEPDB1");

    if (!$conn) {
        $e = oci_error();
        die("❌ Error de conexión: " . $e['message']);
    }

    $sql = "INSERT INTO reseñas (producto_id, usuario, comentario, calificacion)
            VALUES (:producto_id, :usuario, :comentario, :calificacion)";
    
    $stmt = oci_parse($conn, $sql);

    oci_bind_by_name($stmt, ":producto_id", $producto_id);
    oci_bind_by_name($stmt, ":usuario", $usuario);
    oci_bind_by_name($stmt, ":comentario", $comentario);
    oci_bind_by_name($stmt, ":calificacion", $calificacion);

    if (oci_execute($stmt)) {
        echo "✅ Reseña guardada con éxito.";
    } else {
        $e = oci_error($stmt);
        echo "❌ Error al guardar la reseña: " . $e['message'];
    }

    oci_free_statement($stmt);
    oci_close($conn);
} else {
    echo "⚠️ No se recibió un formulario válido.";
}
?>
