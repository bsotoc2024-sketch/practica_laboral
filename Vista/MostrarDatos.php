<?php
/**
 * Vista: MostrarDatos
 * Renderiza los datos cargados desde un Excel almacenados en $_SESSION['datos_excel'] y
 * permite filtrarlos mediante tres select dependientes.
 *
 * Entradas (GET):
 * - tipo_filtro: motivo|tramo|codigo_comuna|codigo_deis
 * - sub_filtro: clave del subfiltro cuando aplica (p.ej., codigo_comuna_procedencia)
 * - valor_filtro: valor exacto a filtrar en la columna seleccionada
 *
 * Dependencias:
 * - Requiere que $_SESSION['datos_excel'] sea un arreglo bidimensional donde la fila 0 es el encabezado.
 * - Incluye Controlador/conexion_DB.php para disponibilidad de conexión si se necesitara.
 */
session_start();
require_once __DIR__ . '/../Controlador/conexion_DB.php';

$datos = $_SESSION['datos_excel'] ?? [];

// Opciones de filtro principal
$filtros = [
    'motivo' => 'MOTIVO',
    'tramo' => 'TRAMO',
    'codigo_comuna' => 'COMUNA',
    'codigo_deis' => 'DEIS'
];

// Subfiltros para comuna y DEIS/código centro
$subfiltros = [
    'codigo_comuna' => [
        'codigo_comuna_procedencia' => 'CODIGO_COMUNA_PROCEDENCIA',
        'codigo_comuna_destino' => 'CODIGO_COMUNA_DESTINO'
    ],
    'codigo_deis' => [
        'codigo_centro_procedencia' => 'CODIGO_CENTRO_PROCEDENCIA',
        'codigo_centro_destino' => 'CODIGO_CENTRO_DESTINO'
    ]
];

// Obtener selección actual
$tipo_filtro = $_GET['tipo_filtro'] ?? 'motivo';
$sub_filtro = $_GET['sub_filtro'] ?? '';
$valor_filtro = $_GET['valor_filtro'] ?? '';

// Determinar la columna a filtrar
$columna_filtrar = $filtros[$tipo_filtro] ?? '';
if (isset($subfiltros[$tipo_filtro]) && isset($subfiltros[$tipo_filtro][$sub_filtro])) {
    $columna_filtrar = $subfiltros[$tipo_filtro][$sub_filtro];
}

// Buscar el índice de la columna seleccionada
$col_index = null;
if (!empty($datos) && $columna_filtrar) {
    foreach ($datos[0] as $i => $col) {
        if (trim($col) == $columna_filtrar) {
            $col_index = $i;
            break;
        }
    }
}

// Obtener valores únicos para el tercer combobox
$valores_unicos = [];
if ($col_index !== null) {
    foreach ($datos as $i => $fila) {
        if ($i === 0) continue; // omitir fila de encabezado
        $val = $fila[$col_index] ?? '';
        if ($val !== '') $valores_unicos[$val] = true;
    }
    $valores_unicos = array_keys($valores_unicos);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos del Excel</title>
    <script>
        // Actualiza el subfiltro en la URL al cambiar el primer select (provoca recarga)
        function actualizarSubFiltro() {
            var tipo = document.getElementById('tipo_filtro').value;
            window.location.href = '?tipo_filtro=' + tipo;
        }
        // Actualiza los valores del tercer select según el tipo y subfiltro seleccionados (provoca recarga)
        function actualizarValores() {
            var tipo = document.getElementById('tipo_filtro').value;
            var sub = document.getElementById('sub_filtro') ? document.getElementById('sub_filtro').value : '';
            window.location.href = '?tipo_filtro=' + tipo + (sub ? '&sub_filtro=' + sub : '');
        }
    </script>
</head>
<body>
    <h1>Datos del Excel</h1>
    <form method="get">
        <label for="tipo_filtro">Filtrar por:</label>
        <select name="tipo_filtro" id="tipo_filtro" onchange="actualizarSubFiltro()">
            <?php foreach ($filtros as $key => $label): ?>
                <option value="<?php echo $key; ?>" <?php if ($tipo_filtro == $key) echo 'selected'; ?>>
                    <?php echo $label; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($subfiltros[$tipo_filtro])): ?>
            <label for="sub_filtro"><?php echo $tipo_filtro == 'codigo_comuna' ? 'Comuna:' : 'Centro:'; ?></label>
            <select name="sub_filtro" id="sub_filtro" onchange="actualizarValores()">
                <?php foreach ($subfiltros[$tipo_filtro] as $key => $label): ?>
                    <option value="<?php echo $key; ?>" <?php if ($sub_filtro == $key) echo 'selected'; ?>>
                        <?php echo $label; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
        <label for="valor_filtro"><?php echo $columna_filtrar; ?>:</label>
        <select name="valor_filtro" id="valor_filtro">
            <option value="">Todos</option>
            <?php foreach ($valores_unicos as $val): ?>
                <option value="<?php echo htmlspecialchars($val); ?>" <?php if ($valor_filtro == $val) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($val); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrar</button>
    </form>
    <table border="1">
        <tbody>
            <?php foreach ($datos as $i => $fila): ?>
                <?php
                if ($i === 0) {
                    echo '<tr>';
                    foreach ($fila as $celda) {
                        echo '<th>' . htmlspecialchars($celda) . '</th>';
                    }
                    echo '</tr>';
                    continue;
                }
                // Filtrar por el valor seleccionado
                if ($col_index !== null && $valor_filtro && ($fila[$col_index] ?? '') !== $valor_filtro) {
                    continue;
                }
                ?>
                <tr>
                    <?php foreach ($fila as $celda): ?>
                        <td><?php echo htmlspecialchars($celda); ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="../index.php">Volver</a>
</body>
</html>