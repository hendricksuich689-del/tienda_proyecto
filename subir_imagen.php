<?php
if ($_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $nombre_archivo = uniqid() . '_' . $_FILES['imagen']['name'];
    $ruta_destino = 'imagenes/' . $nombre_archivo;
    
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_destino)) {
        // Guardar $nombre_archivo en la base de datos
        return $nombre_archivo;
    }
}
return 'default.jpg';
?>