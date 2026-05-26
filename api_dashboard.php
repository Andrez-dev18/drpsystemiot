<?php
session_start();
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit(json_encode(["error" => "No autorizado"]));
}

require 'config/conexion.php';
$columna_orden = "id_registro"; 

$respuesta = [
    "kpis" => [],
    "sensores" => [],
    "html" => [],
    "graficos" => []
];

// 1. KPIs de Clima
$resTemp = $conexion->query("SELECT valor_intensidad FROM metricas_sensores WHERE sensor = 'temperatura' ORDER BY $columna_orden DESC LIMIT 1");
$respuesta['kpis']['temp'] = ($row = $resTemp->fetch_assoc()) ? $row['valor_intensidad'] : '--';

$resHum = $conexion->query("SELECT valor_intensidad FROM metricas_sensores WHERE sensor = 'humedad' ORDER BY $columna_orden DESC LIMIT 1");
$respuesta['kpis']['hum'] = ($row = $resHum->fetch_assoc()) ? $row['valor_intensidad'] : '--';

// 2. KPIs de DRP
$resDrp = $conexion->query("SELECT * FROM metricas_drp ORDER BY id_drp DESC LIMIT 1");
if ($resDrp && $rowDrp = $resDrp->fetch_assoc()) {
    $respuesta['kpis']['drp_fecha'] = date("d/M, H:i", strtotime($rowDrp['fecha_hora']));
    $respuesta['kpis']['drp_volumen'] = number_format($rowDrp['volumen_mb'], 2);
    $respuesta['kpis']['drp_tiempo'] = number_format($rowDrp['tiempo_segundos'], 2);
    $respuesta['kpis']['drp_vel'] = number_format($rowDrp['velocidad_mbs'], 2);
    $respuesta['kpis']['drp_efec'] = round($rowDrp['efectividad']);
} else {
    $respuesta['kpis']['drp_fecha'] = "--";
    $respuesta['kpis']['drp_volumen'] = "0.00";
    $respuesta['kpis']['drp_tiempo'] = "0.00";
    $respuesta['kpis']['drp_vel'] = "0.00";
    $respuesta['kpis']['drp_efec'] = 100;
}

// 3. Matriz de Sensores
function getEstado($conexion, $sensor, $col_orden) {
    $res = $conexion->query("SELECT evento FROM metricas_sensores WHERE sensor = '$sensor' ORDER BY $col_orden DESC LIMIT 1");
    return ($res && $row = $res->fetch_assoc()) ? strtoupper($row['evento']) : 'DESCONOCIDO';
}
$respuesta['sensores']['fuego'] = getEstado($conexion, 'llama', $columna_orden);
$respuesta['sensores']['agua'] = getEstado($conexion, 'agua', $columna_orden);
$respuesta['sensores']['puerta'] = getEstado($conexion, 'puerta', $columna_orden);
$respuesta['sensores']['radar'] = getEstado($conexion, 'perimetro', $columna_orden);

// 4. Terminal de Auditoría (HTML pre-renderizado)
$resLogs = $conexion->query("SELECT TIME(fecha_hora) as hora, mensaje FROM logs_consola ORDER BY id_log DESC LIMIT 7");
$logsHtml = "";
if ($resLogs) {
    while ($log = $resLogs->fetch_assoc()) {
        $msg = $log['mensaje'];
        $color = "text-gray-400"; // Color por defecto
        
        // Cambiar colores dinámicamente según el contenido del texto para estética hacker
        if (strpos($msg, '🚨') !== false || strpos($msg, 'CRITICA') !== false) {
            $color = "text-drp-red font-bold";
        } elseif (strpos($msg, '[?]') !== false || strpos($msg, 'EVALUANDO') !== false) {
            $color = "text-drp-orange";
        } elseif (strpos($msg, '✅') !== false || strpos($msg, 'normalizado') !== false) {
            $color = "text-drp-green";
        }
        
        $logsHtml .= '<div class="' . $color . '"><span class="text-gray-600">[' . $log['hora'] . ']</span> ' . htmlspecialchars($msg) . '</div>';
    }
}
$respuesta['html']['terminal'] = $logsHtml;

// 5. Gráficos (Clima y Severidad)
$resClima = $conexion->query("SELECT valor_intensidad, sensor FROM metricas_sensores WHERE sensor IN ('temperatura', 'humedad') ORDER BY $columna_orden DESC LIMIT 12");
$dTemp = []; $dHum = [];
while ($row = $resClima->fetch_assoc()) {
    if($row['sensor'] == 'temperatura' && count($dTemp) < 6) $dTemp[] = $row['valor_intensidad'];
    if($row['sensor'] == 'humedad' && count($dHum) < 6) $dHum[] = $row['valor_intensidad'];
}
$respuesta['graficos']['temp'] = empty($dTemp) ? [0,0,0,0,0,0] : array_reverse($dTemp);
$respuesta['graficos']['hum'] = empty($dHum) ? [0,0,0,0,0,0] : array_reverse($dHum);

$resSev = $conexion->query("
    SELECT 
        SUM(CASE WHEN evento LIKE '%optimo%' OR evento LIKE '%despejado%' THEN 1 ELSE 0 END) as verdes,
        SUM(CASE WHEN evento LIKE '%fuga%' OR evento LIKE '%sospechos%' OR evento LIKE '%amarilla%' THEN 1 ELSE 0 END) as naranjas,
        SUM(CASE WHEN evento LIKE '%critica%' OR evento LIKE '%intruso%' OR evento LIKE '%peligro%' OR evento LIKE '%apertura%' THEN 1 ELSE 0 END) as rojos
    FROM metricas_sensores
");
$sev = $resSev ? $resSev->fetch_assoc() : ['verdes'=>0, 'naranjas'=>0, 'rojos'=>0];
$respuesta['graficos']['severidad'] = [(int)$sev['verdes'], (int)$sev['naranjas'], (int)$sev['rojos']];

header('Content-Type: application/json');
echo json_encode($respuesta);
?>