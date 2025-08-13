<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Excel</title>
</head>
<body>
    <h1>Subir archivo Excel</h1>
    <form action="/practica/Controlador/ProcesarExcel.php" method="post" enctype="multipart/form-data">
        <input type="file" name="archivo_excel" accept=".xlsx,.xls">
        <button type="submit">Subir y analizar</button>
    </form>
</body>
</html>