<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}


require 'config/conexion.php';

$sql = "SELECT * FROM config_servidores ORDER BY id_server DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DRP - Panel de Control</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-white font-sans flex h-screen overflow-hidden">

    <aside class="w-64 bg-gray-800 border-r border-gray-700 flex flex-col justify-between">
        <div>
            <div class="h-20 flex items-center justify-center border-b border-gray-700">
                <h1 class="text-2xl font-bold uppercase tracking-wider">DRP <span class="text-orange-500">Core</span></h1>
            </div>
            <nav class="mt-6 px-4">
                <a href="panelcontrol.php" class="block py-3 px-4 rounded transition bg-gray-700 text-orange-400 border-l-4 border-orange-500 mb-2">
                    Gestión de Nodos
                </a>
                <a href="panel_telegram.php" class="block py-3 px-4 rounded transition hover:bg-gray-700 hover:text-blue-400 mb-2">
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
                    <h3 class="text-lg font-bold">Nodos Conectados</h3>
                    <button onclick="abrirModal('add')" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-sm font-bold transition">
                        + Agregar Nodo
                    </button>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-900 text-gray-400 text-sm uppercase">
                            <th class="py-4 px-6 font-semibold">Identificador</th>
                            <th class="py-4 px-6 font-semibold">IP Address</th>
                            <th class="py-4 px-6 font-semibold">Sistema</th>
                            <th class="py-4 px-6 font-semibold">Rol</th>
                            <th class="py-4 px-6 font-semibold text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = $resultado->fetch_assoc()): ?>
                            <tr class="border-b border-gray-700 hover:bg-gray-750 transition <?php echo ($fila['estado_activo'] == 0) ? 'opacity-50' : ''; ?>">
                                <td class="py-4 px-6 font-medium"><?php echo htmlspecialchars($fila['nombre_identificador']); ?></td>
                                <td class="py-4 px-6 font-mono text-gray-300"><?php echo htmlspecialchars($fila['ip_address']); ?></td>
                                <td class="py-4 px-6 capitalize">
                                    <?php echo htmlspecialchars($fila['sistema_operativo']); ?>
                                    <?php if ($fila['estado_activo'] == 1): ?>
                                        <span class="ml-2 text-[10px] text-green-400 border border-green-400 px-1 rounded uppercase">Online</span>
                                    <?php else: ?>
                                        <span class="ml-2 text-[10px] text-gray-500 border border-gray-500 px-1 rounded uppercase">Offline</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6">
                                    <?php if ($fila['tipo_nodo'] == 'peligro'): ?>
                                        <span class="bg-red-900/50 text-red-400 py-1 px-3 rounded-full text-xs font-bold border border-red-800">PELIGRO</span>
                                    <?php else: ?>
                                        <span class="bg-blue-900/50 text-blue-400 py-1 px-3 rounded-full text-xs font-bold border border-blue-800">RESPALDO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <button onclick="abrirModal('edit', <?php echo $fila['id_server']; ?>, '<?php echo htmlspecialchars($fila['nombre_identificador'], ENT_QUOTES); ?>', '<?php echo $fila['ip_address']; ?>', '<?php echo htmlspecialchars($fila['ssh_usuario'], ENT_QUOTES); ?>', '<?php echo $fila['sistema_operativo']; ?>', '<?php echo $fila['tipo_nodo']; ?>', '<?php echo htmlspecialchars($fila['ruta_respaldo'] ?? '', ENT_QUOTES); ?>')" class="text-blue-400 hover:text-blue-500 transition font-bold mr-4">Editar</button>

                                    <?php if ($fila['estado_activo'] == 1): ?>
                                        <a href="crud_nodos.php?action=toggle_status&id=<?php echo $fila['id_server']; ?>&status=0" class="text-red-400 hover:text-red-500 transition font-bold" onclick="return confirm('¿Desactivar este nodo?');">Desactivar</a>
                                    <?php else: ?>
                                        <a href="crud_nodos.php?action=toggle_status&id=<?php echo $fila['id_server']; ?>&status=1" class="text-green-400 hover:text-green-500 transition font-bold">Activar</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modalNodo" class="hidden fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center">
            <div class="bg-gray-800 p-6 rounded-lg w-96 border border-gray-600">
                <h3 id="modalTitle" class="text-xl font-bold mb-4 text-orange-500">Registrar Nuevo Nodo</h3>

                <form action="crud_nodos.php" method="POST">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id_server" id="nodo_id" value="">

                    <div class="mb-3">
                        <label class="text-sm text-gray-400">Nombre / Identificador</label>
                        <input type="text" name="nombre" id="nodo_nombre" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-orange-500 outline-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="text-sm text-gray-400">Dirección IP</label>
                        <input type="text" name="ip" id="nodo_ip" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-orange-500 outline-none" required>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div>
                            <label class="text-sm text-gray-400">Usuario SSH</label>
                            <input type="text" name="ssh_user" id="nodo_ssh_user" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-orange-500 outline-none" required>
                        </div>
                        <div>
                            <label class="text-sm text-gray-400">Clave SSH</label>
                            <input type="password" name="ssh_pass" id="nodo_ssh_pass" placeholder="***" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-orange-500 outline-none">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div>
                            <label class="text-sm text-gray-400">Sistema</label>
                            <select name="so" id="nodo_so" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 outline-none">
                                <option value="windows">Windows</option>
                                <option value="linux">Linux</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm text-gray-400">Rol DRP</label>
                            <select name="tipo" id="nodo_tipo" class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 outline-none">
                                <option value="respaldo">Respaldo</option>
                                <option value="peligro">Peligro</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="text-sm text-gray-400">Ruta de Respaldo</label>
                        <input type="text" name="ruta" id="nodo_ruta" placeholder="C:/Users/..." class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-orange-500 outline-none">
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('modalNodo').classList.add('hidden')" class="bg-gray-600 hover:bg-gray-500 px-4 py-2 rounded font-bold transition">Cancelar</button>
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded font-bold transition">Guardar</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function abrirModal(modo, id = '', nombre = '', ip = '', user = '', so = 'windows', tipo = 'respaldo', ruta = '') {
                // Abrir ventana
                document.getElementById('modalNodo').classList.remove('hidden');

                // Setear acción y título
                document.getElementById('formAction').value = modo;

                if (modo === 'add') {
                    document.getElementById('modalTitle').innerText = 'Registrar Nuevo Nodo';
                    document.getElementById('nodo_ssh_pass').required = true;
                    // Limpiar campos
                    document.getElementById('nodo_id').value = '';
                    document.getElementById('nodo_nombre').value = '';
                    document.getElementById('nodo_ip').value = '';
                    document.getElementById('nodo_ssh_user').value = '';
                    document.getElementById('nodo_ssh_pass').value = '';
                    document.getElementById('nodo_so').value = 'windows';
                    document.getElementById('nodo_tipo').value = 'respaldo';
                    document.getElementById('nodo_ruta').value = '';
                } else {
                    document.getElementById('modalTitle').innerText = 'Editar Nodo';
                    document.getElementById('nodo_ssh_pass').required = false; // Opcional al editar
                    // Llenar campos con los datos de la base de datos
                    document.getElementById('nodo_id').value = id;
                    document.getElementById('nodo_nombre').value = nombre;
                    document.getElementById('nodo_ip').value = ip;
                    document.getElementById('nodo_ssh_user').value = user;
                    document.getElementById('nodo_ssh_pass').value = ''; // Se deja vacío por seguridad
                    document.getElementById('nodo_so').value = so;
                    document.getElementById('nodo_tipo').value = tipo;
                    document.getElementById('nodo_ruta').value = ruta;
                }
            }
        </script>
    </main>
</body>

</html>