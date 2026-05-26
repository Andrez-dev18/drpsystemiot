<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}
require 'config/conexion.php';
// Carga Inicial Rápida...
$col_orden = "id_registro";
$t = $conexion->query("SELECT valor_intensidad FROM metricas_sensores WHERE sensor = 'temperatura' ORDER BY $col_orden DESC LIMIT 1")->fetch_assoc();
$h = $conexion->query("SELECT valor_intensidad FROM metricas_sensores WHERE sensor = 'humedad' ORDER BY $col_orden DESC LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DRP CORE - Dashboard Reactivo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'drp-bg': '#121824',
                        'drp-panel': '#1e293b',
                        'drp-orange': '#f97316',
                        'drp-green': '#10b981',
                        'drp-red': '#ef4444',
                        'drp-border': '#334155'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-drp-bg text-gray-300 font-sans h-screen flex overflow-hidden">

    <aside class="w-64 bg-drp-panel border-r border-drp-border flex-col justify-between hidden md:flex">
        <div>
            <div class="h-16 flex items-center justify-center border-b border-drp-border">
                <h1 class="text-xl font-bold text-white tracking-widest">DRP <span class="text-drp-orange">CORE</span></h1>
            </div>
            <nav class="mt-6 px-4 space-y-2">
                <a href="#" class="block px-4 py-2 bg-drp-bg text-drp-orange border-l-2 border-drp-orange rounded-r-md font-medium"><i class="fa-solid fa-chart-line w-6"></i> Dashboard Visual</a>
            </nav>
        </div>
        <div class="p-4">
            <a href="login.php" class="block w-full text-center px-4 py-2 bg-drp-red text-white font-bold rounded-md hover:bg-red-600 transition"><i class="fa-solid fa-power-off mr-2"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto relative">
        <header class="h-16 flex items-center justify-between px-4 md:px-8 bg-drp-bg border-b border-drp-border sticky top-0 z-20">
            <div class="flex items-center">
                <button id="mobileMenuBtn" class="md:hidden mr-4 text-gray-400"><i class="fa-solid fa-bars text-2xl"></i></button>
                <div class="text-lg hidden sm:block">Bienvenido, <span class="text-drp-orange font-bold"><?= htmlspecialchars($_SESSION['nombre']) ?></span></div>
            </div>
            <div class="flex items-center space-x-2 bg-drp-panel px-4 py-1.5 rounded-full border border-drp-border shadow-md">
                <span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-drp-green opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-drp-green"></span></span>
                <span class="text-xs md:text-sm font-semibold tracking-wide text-drp-green uppercase">Live Sync</span>
            </div>
        </header>

        <div class="p-4 md:p-8 space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Clima | Temp</p>
                        <p class="text-3xl font-bold text-white mt-1"><span id="val-temp"><?= $t['valor_intensidad'] ?? '--' ?></span> <span class="text-lg text-gray-500">°C</span></p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-drp-bg rounded-full text-drp-orange text-xl"><i class="fa-solid fa-temperature-half"></i></div>
                </div>
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Clima | Humedad</p>
                        <p class="text-3xl font-bold text-white mt-1"><span id="val-hum"><?= $h['valor_intensidad'] ?? '--' ?></span> <span class="text-lg text-gray-500">%</span></p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-drp-bg rounded-full text-blue-400 text-xl"><i class="fa-solid fa-droplet"></i></div>
                </div>
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Efectividad DRP</p>
                        <p class="text-3xl font-bold text-drp-green mt-1"><span id="val-drp-efec">100</span> <span class="text-lg text-drp-green">%</span></p>
                    </div>
                    <div class="w-12 h-12 flex items-center justify-center bg-drp-bg rounded-full text-drp-green text-xl"><i class="fa-solid fa-shield-check"></i> <i class="fa-solid fa-server"></i></div>
                </div>
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">Último Incidente</p>
                        <p id="val-drp-fecha" class="text-lg font-bold text-white mt-1">Sincronizando...</p>
                        <p class="text-xs text-drp-orange mt-1">Datos Rescatados: <span id="val-drp-vol">0</span> MB</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex flex-col">
                    <h2 class="text-lg font-bold text-white mb-4"><i class="fa-solid fa-chart-area mr-2 text-drp-orange"></i>Evolución Ambiental Live</h2>
                    <div class="relative flex-1 min-h-[250px]"><canvas id="climaChart"></canvas></div>
                </div>
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex flex-col justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-white mb-4 border-b border-drp-border pb-2"><i class="fa-solid fa-network-wired mr-2 text-drp-orange"></i>Estado de Nodos</h2>
                        <ul class="space-y-3">
                            <li class="flex justify-between items-center bg-[#0a0f18] p-3 rounded border border-drp-border">
                                <div>
                                    <p class="text-sm text-white font-semibold">SERVER PRINCIPAL</p>
                                    <p class="text-xs text-gray-400">192.168.1.7</p>
                                </div><span class="bg-drp-green/20 text-drp-green border border-drp-green/50 px-2 py-1 rounded text-xs font-bold animate-pulse">ONLINE</span>
                            </li>
                            <li class="flex justify-between items-center bg-[#0a0f18] p-3 rounded border border-drp-border">
                                <div>
                                    <p class="text-sm text-white font-semibold">SERVER SECUNDARIO</p>
                                    <p class="text-xs text-gray-400">192.168.1.18</p>
                                </div><span class="bg-drp-green/20 text-drp-green border border-drp-green/50 px-2 py-1 rounded text-xs font-bold animate-pulse">ONLINE</span>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-6">
                        <h2 class="text-lg font-bold text-white mb-4 border-b border-drp-border pb-2"><i class="fa-solid fa-stopwatch mr-2 text-drp-orange"></i>Rendimiento Último DRP</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-[#0a0f18] p-3 rounded border border-drp-border text-center">
                                <p class="text-xs text-gray-400">Tiempo Transfer.</p>
                                <p class="text-xl font-bold text-white"><span id="val-drp-tiempo">0.00</span> <span class="text-xs text-drp-orange">seg</span></p>
                            </div>
                            <div class="bg-[#0a0f18] p-3 rounded border border-drp-border text-center">
                                <p class="text-xs text-gray-400">Velocidad</p>
                                <p class="text-xl font-bold text-white"><span id="val-drp-vel">0.00</span> <span class="text-xs text-drp-orange">MB/s</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-drp-panel border border-drp-border p-5 rounded-lg shadow-lg flex flex-col">
                    <h2 class="text-lg font-bold text-white mb-4"><i class="fa-solid fa-shield-halved mr-2 text-drp-orange"></i>Severidad Histórica</h2>
                    <div class="relative flex-1 flex items-center justify-center min-h-[200px]"><canvas id="severidadChart"></canvas></div>
                </div>
                <div class="lg:col-span-2 bg-[#0a0f18] border border-drp-border p-5 rounded-lg shadow-lg flex flex-col">
                    <h2 class="text-lg font-bold text-white mb-4"><i class="fa-solid fa-terminal mr-2 text-gray-400"></i>Terminal de Auditoría Live</h2>
                    <div id="terminal-logs" class="flex-1 overflow-y-auto space-y-3 font-mono text-base">Cargando telemetría...</div>
                </div>
            </div>

            <h2 class="text-lg font-bold text-white mt-4 border-b border-drp-border pb-2"><i class="fa-solid fa-microchip mr-2 text-drp-orange"></i>Matriz de Hardware IoT</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pb-8">
                <div id="card-fuego" class="bg-drp-panel border border-drp-border p-4 rounded-lg flex flex-col items-center justify-center transition-all duration-500"><i class="fa-solid fa-fire-flame-curved text-3xl text-gray-500 mb-2" id="icon-fuego"></i><span class="text-gray-400 text-sm font-semibold">Sensor Fuego</span><span id="badge-fuego" class="font-bold mt-2 text-xs bg-drp-bg px-3 py-1 rounded-full w-full text-center border border-drp-border text-gray-500">SYNC...</span></div>
                <div id="card-agua" class="bg-drp-panel border border-drp-border p-4 rounded-lg flex flex-col items-center justify-center transition-all duration-500"><i class="fa-solid fa-water text-3xl text-gray-500 mb-2" id="icon-agua"></i><span class="text-gray-400 text-sm font-semibold">Sensor Agua</span><span id="badge-agua" class="font-bold mt-2 text-xs bg-drp-bg px-3 py-1 rounded-full w-full text-center border border-drp-border text-gray-500">SYNC...</span></div>
                <div id="card-puerta" class="bg-drp-panel border border-drp-border p-4 rounded-lg flex flex-col items-center justify-center transition-all duration-500"><i class="fa-solid fa-door-open text-3xl text-gray-500 mb-2" id="icon-puerta"></i><span class="text-gray-400 text-sm font-semibold">Gabinete</span><span id="badge-puerta" class="font-bold mt-2 text-xs bg-drp-bg px-3 py-1 rounded-full w-full text-center border border-drp-border text-gray-500">SYNC...</span></div>
                <div id="card-radar" class="bg-drp-panel border border-drp-border p-4 rounded-lg flex flex-col items-center justify-center transition-all duration-500"><i class="fa-solid fa-person-walking-dashed-line-arrow-right text-3xl text-gray-500 mb-2" id="icon-radar"></i><span class="text-gray-400 text-sm font-semibold">Perímetro</span><span id="badge-radar" class="font-bold mt-2 text-xs bg-drp-bg px-3 py-1 rounded-full w-full text-center border border-drp-border text-gray-500">SYNC...</span></div>
            </div>
        </div>
    </main>

    <script>
        // Inicialización de Gráficos Vacíos (Se llenan con JS)
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.borderColor = '#334155';
        const ctxClima = document.getElementById('climaChart').getContext('2d');
        const climaChart = new Chart(ctxClima, {
            type: 'line',
            data: {
                labels: ['T-5', 'T-4', 'T-3', 'T-2', 'T-1', 'Live'],
                datasets: [{
                        label: 'Temperatura (°C)',
                        data: [],
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Humedad (%)',
                        data: [],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 0
                }
            } // Animación en 0 para que no salte feo al actualizar
        });

        const ctxSev = document.getElementById('severidadChart').getContext('2d');
        const severidadChart = new Chart(ctxSev, {
            type: 'doughnut',
            data: {
                labels: ['Óptimos', 'Advertencias', 'Críticos'],
                datasets: [{
                    data: [],
                    backgroundColor: ['#10b981', '#f97316', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                animation: {
                    duration: 0
                }
            }
        });

        // 🚀 MOTOR REACTIVO AJAX (Polling cada 2000ms)
        function actualizarDashboard() {
            fetch('api_dashboard.php')
                .then(response => response.json())
                .then(data => {
                    // Actualizar KPIs Textuales
                    document.getElementById('val-temp').textContent = data.kpis.temp;
                    document.getElementById('val-hum').textContent = data.kpis.hum;
                    document.getElementById('val-drp-efec').textContent = data.kpis.drp_efec;
                    document.getElementById('val-drp-fecha').textContent = data.kpis.drp_fecha;
                    document.getElementById('val-drp-vol').textContent = data.kpis.drp_volumen;
                    document.getElementById('val-drp-tiempo').textContent = data.kpis.drp_tiempo;
                    document.getElementById('val-drp-vel').textContent = data.kpis.drp_vel;

                    // Actualizar Terminal
                    document.getElementById('terminal-logs').innerHTML = data.html.terminal;

                    // Actualizar Gráficos Live
                    climaChart.data.datasets[0].data = data.graficos.temp;
                    climaChart.data.datasets[1].data = data.graficos.hum;
                    climaChart.update();
                    severidadChart.data.datasets[0].data = data.graficos.severidad;
                    severidadChart.update();

                    // Función para pintar la Matriz de Hardware
                    const pintarSensor = (sensor, estadoStr, iconId, badgeId, cardId) => {
                        const icon = document.getElementById(iconId);
                        const badge = document.getElementById(badgeId);
                        const card = document.getElementById(cardId);

                        badge.textContent = estadoStr;
                        // Resetear clases
                        icon.className = icon.className.replace(/text-(drp-red|drp-orange|drp-green|gray-500)/g, '');
                        badge.className = badge.className.replace(/text-(drp-red|drp-orange|drp-green|gray-500)/g, '');
                        card.className = card.className.replace(/shadow-\[.*?\] border-drp-red\/50/g, '');
                        badge.classList.remove('animate-pulse');

                        if (estadoStr.includes('CRITICA') || estadoStr.includes('PELIGRO') || estadoStr.includes('APERTURA') || estadoStr.includes('INTRUSO') || estadoStr.includes('SOSPECHOSA')) {
                            icon.classList.add('text-drp-red');
                            badge.classList.add('text-drp-red', 'animate-pulse');
                            card.classList.add('shadow-[0_0_15px_rgba(239,68,68,0.15)]', 'border-drp-red/50');
                        } else if (estadoStr.includes('FUGA') || estadoStr.includes('AMARILLA')) {
                            icon.classList.add('text-drp-orange');
                            badge.classList.add('text-drp-orange');
                        } else {
                            icon.classList.add('text-gray-500');
                            badge.classList.add('text-drp-green');
                        }
                    };

                    pintarSensor('fuego', data.sensores.fuego, 'icon-fuego', 'badge-fuego', 'card-fuego');
                    pintarSensor('agua', data.sensores.agua, 'icon-agua', 'badge-agua', 'card-agua');
                    pintarSensor('puerta', data.sensores.puerta, 'icon-puerta', 'badge-puerta', 'card-puerta');
                    pintarSensor('radar', data.sensores.radar, 'icon-radar', 'badge-radar', 'card-radar');
                })
                .catch(err => console.error("Error sincronizando telemetría:", err));
        }

        // Ejecutar inmediatamente y luego cada 2 segundos
        actualizarDashboard();
        setInterval(actualizarDashboard, 2000);
    </script>
</body>

</html>