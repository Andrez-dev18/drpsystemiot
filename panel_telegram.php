<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

require 'config/conexion.php';

// Traemos todos los contactos de Telegram
$sql = "SELECT * FROM config_telegram ORDER BY id_telegram DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DRP - Alertas Telegram</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white font-sans flex h-screen overflow-hidden">

    <aside class="w-64 bg-gray-800 border-r border-gray-700 flex flex-col justify-between">
        <div>
            <div class="h-20 flex items-center justify-center border-b border-gray-700">
                <h1 class="text-2xl font-bold uppercase tracking-wider">DRP <span class="text-orange-500">Core</span></h1>
            </div>
            <nav class="mt-6 px-4">
                <a href="panelcontrol.php" class="block py-3 px-4 rounded transition hover:bg-gray-700 hover:text-orange-400 mb-2">
                    Gestión de Nodos
                </a>
                <a href="panel_telegram.php" class="block py-3 px-4 rounded transition bg-gray-700 text-blue-400 border-l-4 border-blue-500 mb-2">
                    Alertas Telegram
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-gray-700">
            <a href="logout.php" class="block w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-center rounded transition font-bold">
                Cerrar Sesión
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-y-auto relative">
        <header class="h-20 bg-gray-800 border-b border-gray-700 flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold">Bienvenido, <span class="text-orange-500"><?php echo $_SESSION['nombre']; ?></span></h2>
            <div class="flex items-center gap-3">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <span class="text-green-400 font-mono tracking-widest">SISTEMA ESTABLE</span>
            </div>
        </header>

        <div class="p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-3 bg-gray-800 rounded-lg border border-gray-700 shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-700 flex justify-between items-center">
                    <h3 class="text-lg font-bold">Directorio de Alertas (Gerencia)</h3>
                    <button onclick="abrirModalTelegram('add')" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm font-bold transition">
                        + Agregar Contacto
                    </button>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-900 text-gray-400 text-sm uppercase">
                            <th class="py-4 px-6 font-semibold">Nombre / Cargo</th>
                            <th class="py-4 px-6 font-semibold">Chat ID (Telegram)</th>
                            <th class="py-4 px-6 font-semibold">Estado de Alertas</th>
                            <th class="py-4 px-6 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr class="border-b border-gray-700 hover:bg-gray-750 transition <?php echo ($fila['notificar_alertas_criticas'] == 0) ? 'opacity-50' : ''; ?>">
                                <td class="py-4 px-6 font-medium"><?php echo htmlspecialchars($fila['nombre_contacto']); ?></td>
                                <td class="py-4 px-6 font-mono text-gray-300"><?php echo htmlspecialchars($fila['chat_id']); ?></td>
                                <td class="py-4 px-6">
                                    <?php if ($fila['notificar_alertas_criticas'] == 1): ?>
                                        <span class="bg-green-900/50 text-green-400 py-1 px-3 rounded-full text-xs font-bold border border-green-800">RECIBIENDO</span>
                                    <?php else: ?>
                                        <span class="bg-gray-800 text-gray-500 py-1 px-3 rounded-full text-xs font-bold border border-gray-600">SILENCIADO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button onclick="abrirModalTelegram('edit', <?php echo $fila['id_telegram']; ?>, '<?php echo htmlspecialchars($fila['nombre_contacto'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($fila['chat_id'], ENT_QUOTES); ?>')" class="text-blue-400 hover:text-blue-500 transition font-bold mr-4">Editar</button>
                                    
                                    <?php if ($fila['notificar_alertas_criticas'] == 1): ?>
                                        <a href="crud_telegram.php?action=toggle_status&id=<?php echo $fila['id_telegram']; ?>&status=0" class="text-orange-400 hover:text-orange-500 transition font-bold" onclick="return confirm('¿Silenciar a este usuario?');">Silenciar</a>
                                    <?php else: ?>
                                        <a href="crud_telegram.php?action=toggle_status&id=<?php echo $fila['id_telegram']; ?>&status=1" class="text-green-400 hover:text-green-500 transition font-bold">Activar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modalTelegram" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center">
            <div class="bg-gray-800 p-6 rounded-lg w-96 border border-gray-600">
                <h3 id="modalTitle" class="text-xl font-bold mb-4 text-blue-500">Registrar Contacto</h3>
                
                <form action="crud_telegram.php" method="POST">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id_telegram" id="tg_id" value="">

                    <div class="mb-4">
                        <label class="text-sm text-gray-400">Nombre o Cargo (Ej: Gerente TI)</label>
                        <input type="text" name="nombre" id="tg_nombre" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-blue-500 outline-none" required>
                    </div>
                    <div class="mb-6">
                        <label class="text-sm text-gray-400">Chat ID de Telegram</label>
                        <input type="text" name="chat_id" id="tg_chat_id" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-blue-500 outline-none" required>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modalTelegram').classList.add('hidden')" class="bg-gray-600 hover:bg-gray-500 px-4 py-2 rounded font-bold transition">Cancelar</button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded font-bold transition">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function abrirModalTelegram(modo, id = '', nombre = '', chat_id = '') {
                document.getElementById('modalTelegram').classList.remove('hidden');
                document.getElementById('formAction').value = modo;
                
                if (modo === 'add') {
                    document.getElementById('modalTitle').innerText = 'Registrar Contacto';
                    document.getElementById('tg_id').value = '';
                    document.getElementById('tg_nombre').value = '';
                    document.getElementById('tg_chat_id').value = '';
                } else {
                    document.getElementById('modalTitle').innerText = 'Editar Contacto';
                    document.getElementById('tg_id').value = id;
                    document.getElementById('tg_nombre').value = nombre;
                    document.getElementById('tg_chat_id').value = chat_id;
                }
            }
        </script>
    </main>
</body>
</html>