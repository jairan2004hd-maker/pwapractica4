<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Calificaciones Docente</title>
    <link rel="stylesheet" href="css/estilo.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-blue': '#1D4ED8',
                        'secondary-gray': '#F3F4F6',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="font-sans">
    <div id="app" class="container-app">
        <header id="header-nav" class="bg-white shadow-md p-4 flex justify-between items-center hidden">
            <h1 class="text-2xl font-bold text-primary-blue">
                <span id="header-title">Sistema de Calificaciones</span>
            </h1>
            <div class="flex items-center space-x-4">
                <span id="user-info" class="text-sm text-gray-600"></span>
                <button id="logout-btn" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-150">
                    Salir
                </button>
            </div>
        </header>

        <main id="main-content" class="section-content p-4 md:p-8"></main>

        <footer class="p-4 bg-gray-800 text-white text-center text-sm">
            Sistema desarrollado para la gestión de calificaciones (Docente/Estudiante)
        </footer>
    </div>

    <script>

        const MOCK_DATA = {
            usuarios: [
                { id: 101, apellidos: 'García', nombre: 'Carlos', email: 'docente@test.com', contrasena: 'password', rol: 1 },
                { id: 201, apellidos: 'López', nombre: 'Ana', email: 'estudiante1@test.com', contrasena: 'password', rol: 2 },
                { id: 202, apellidos: 'Martínez', nombre: 'Juan', email: 'estudiante2@test.com', contrasena: 'password', rol: 2 },
            ],
            lugares: [
                { id: 1, nombre: 'Universidad Central', docenteId: 101 },
                { id: 2, nombre: 'Instituto Tecnológico', docenteId: 101 },
            ],
            asignaturas: [
                { id: 10, nombre: 'Programación Web', lugarId: 1, docenteId: 101 },
                { id: 11, nombre: 'Bases de Datos', lugarId: 2, docenteId: 101 },
            ],
        
            asignaturas_estudiante: [
                { id: 1001, lugar_id: 1, asignatura_id: 10, usuario_id: 201 },
                { id: 1002, lugar_id: 2, asignatura_id: 11, usuario_id: 202 }, 
                { id: 1003, lugar_id: 1, asignatura_id: 10, usuario_id: 202 }, 
            ],
    
            notas: [
                { id: 10001, asignatura_id: 10, usuario_id: 201, parcial: 1, teoria: 8.50, practica: 9.00 },
                { id: 10002, asignatura_id: 10, usuario_id: 201, parcial: 2, teoria: 7.00, practica: 7.50 },
                { id: 10003, asignatura_id: 11, usuario_id: 202, parcial: 1, teoria: 9.50, practica: 10.00 },
            ]
        };

        let currentUser = null; 
        const mainContent = document.getElementById('main-content');
        const headerNav = document.getElementById('header-nav');
        const userInfo = document.getElementById('user-info');
        const headerTitle = document.getElementById('header-title');

        function handleLogin(event) {
            event.preventDefault();
            const email = document.getElementById('email').value;
            const contrasena = document.getElementById('password').value;
            const messageBox = document.getElementById('login-message');
            messageBox.textContent = '';


            const user = MOCK_DATA.usuarios.find(u => u.email === email && u.contrasena === contrasena);

            if (user) {
                currentUser = user;
                localStorage.setItem('currentUser', JSON.stringify(user));
                messageBox.innerHTML = '<span class="text-green-600 font-semibold">¡Acceso exitoso! Redirigiendo...</span>';
                setTimeout(renderApp, 500);
            } else {
                messageBox.innerHTML = '<span class="text-red-600 font-semibold">Error: Email o contraseña incorrectos.</span>';
            }
        }

        function renderLogin() {
            headerNav.classList.add('hidden');
            mainContent.className = 'section-content flex items-center justify-center p-4 md:p-8';
            mainContent.innerHTML = `
                <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-2xl">
                    <h2 class="text-3xl font-extrabold text-gray-900 text-center mb-6">Acceso al Sistema</h2>
                    <p class="text-center text-sm text-gray-500 mb-8">
                        Inicie sesión como Docente (docente@test.com) o Estudiante (estudiante1@test.com). Contraseña: 'password'
                    </p>
                    <form id="login-form" class="space-y-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email:</label>
                            <input type="email" id="email" required placeholder="ejemplo@dominio.com"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-primary-blue focus:border-primary-blue transition duration-150">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Contraseña:</label>
                            <input type="password" id="password" required placeholder="********"
                                class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-primary-blue focus:border-primary-blue transition duration-150">
                        </div>
                        <div id="login-message" class="text-center h-5"></div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-base font-medium text-white bg-primary-blue hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-blue transition duration-200">
                            Ingresar al Sistema
                        </button>
                    </form>
                </div>
            `;
            document.getElementById('login-form').addEventListener('submit', handleLogin);
        }

        function renderDocenteDashboard() {
            headerTitle.textContent = 'Dashboard Docente';
            mainContent.className = 'section-content p-4 md:p-8';
            mainContent.innerHTML = `
                <div class="bg-white p-6 rounded-xl shadow-docente mb-8">
                    <h2 class="text-3xl font-bold text-primary-blue mb-2">¡Bienvenido, Docente ${currentUser.nombre} ${currentUser.apellidos}!</h2>
                    <p class="text-gray-600">Gestión completa de Lugares, Asignaturas, Estudiantes y Calificaciones.</p>
                </div>

                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" id="docente-tabs">
                        <button data-tab="estudiantes" class="tab-btn py-3 px-4 border-b-2 font-medium text-sm border-primary-blue text-primary-blue">
                            1. Gestión de Estudiantes
                        </button>
                        <button data-tab="asignar" class="tab-btn py-3 px-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700">
                            2. Asignar Estudiantes a Cursos
                        </button>
                        <button data-tab="notas" class="tab-btn py-3 px-4 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700">
                            3. Ingresar Notas
                        </button>
                    </nav>
                </div>

                <!-- Contenido de las Pestañas -->
                <div id="docente-tab-content" class="mt-6">
                    <!-- El contenido de la pestaña activa se renderizará aquí -->
                </div>
            `;

            const tabContent = document.getElementById('docente-tab-content');
            const tabs = document.querySelectorAll('.tab-btn');

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabName = tab.dataset.tab;
                    tabs.forEach(t => {
                        t.classList.remove('border-primary-blue', 'text-primary-blue');
                        t.classList.add('border-transparent', 'text-gray-500', 'hover:border-gray-300', 'hover:text-gray-700');
                    });
                    tab.classList.add('border-primary-blue', 'text-primary-blue');
                    tab.classList.remove('border-transparent', 'text-gray-500', 'hover:border-gray-300', 'hover:text-gray-700');

                    if (tabName === 'estudiantes') renderEstudiantesTab(tabContent);
                    if (tabName === 'asignar') renderAsignarTab(tabContent);
                    if (tabName === 'notas') renderNotasTab(tabContent);
                });
            });

            renderEstudiantesTab(tabContent);
        }

        function renderEstudiantesTab(container) {
        
            const estudiantes = MOCK_DATA.usuarios.filter(u => u.rol === 2);

            container.innerHTML = `
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Formulario de Ingreso de Estudiante -->
                    <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-lg border-l-4 border-primary-blue">
                        <h3 class="text-xl font-semibold mb-4 text-primary-blue">Ingresar Nuevo Estudiante</h3>
                        <form id="form-nuevo-estudiante" class="space-y-4">
                            <input type="text" id="est_apellidos" placeholder="Apellidos" required class="w-full px-3 py-2 border rounded-lg">
                            <input type="text" id="est_nombre" placeholder="Nombres" required class="w-full px-3 py-2 border rounded-lg">
                            <input type="email" id="est_email" placeholder="Email" required class="w-full px-3 py-2 border rounded-lg">
                            <input type="password" id="est_contrasena" placeholder="Contraseña Inicial" required class="w-full px-3 py-2 border rounded-lg">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg transition duration-150">
                                Registrar Estudiante
                            </button>
                            <div id="estudiante-message" class="text-sm text-center"></div>
                        </form>
                    </div>

                    <!-- Lista de Estudiantes -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                        <h3 class="text-xl font-semibold mb-4 text-gray-800">Estudiantes Registrados (${estudiantes.length})</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-secondary-gray">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Apellido, Nombre</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                        <th class="px-3 py-2 text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-estudiantes" class="divide-y divide-gray-200">
                                    ${estudiantes.map(e => `
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">${e.id}</td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-900">${e.apellidos}, ${e.nombre}</td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-500">${e.email}</td>
                                            <td class="px-3 py-2 whitespace-nowrap text-sm font-medium">
                                                <button data-id="${e.id}" class="text-red-600 hover:text-red-900 ml-2 eliminar-estudiante">Eliminar</button>
                                            </td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;

            
            document.getElementById('form-nuevo-estudiante').addEventListener('submit', (e) => {
                e.preventDefault();
                const newId = Math.max(...MOCK_DATA.usuarios.map(u => u.id)) + 1;
                const newEstudiante = {
                    id: newId,
                    apellidos: document.getElementById('est_apellidos').value,
                    nombre: document.getElementById('est_nombre').value,
                    email: document.getElementById('est_email').value,
                    contrasena: document.getElementById('est_contrasena').value,
                    rol: 2 
                };

                MOCK_DATA.usuarios.push(newEstudiante);
                document.getElementById('estudiante-message').innerHTML = `<span class="text-green-600">¡Estudiante ${newEstudiante.email} registrado con éxito!</span>`;
                e.target.reset();
                renderEstudiantesTab(container); 
            });

            document.querySelectorAll('.eliminar-estudiante').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const idToDelete = parseInt(e.target.dataset.id);
                    if (confirm(`¿Seguro que desea eliminar al estudiante con ID ${idToDelete}? Esto también eliminará sus asignaciones y notas (CASCADE).`)) {
                        MOCK_DATA.usuarios = MOCK_DATA.usuarios.filter(u => u.id !== idToDelete);
                        MOCK_DATA.asignaturas_estudiante = MOCK_DATA.asignaturas_estudiante.filter(ae => ae.usuario_id !== idToDelete);
                        MOCK_DATA.notas = MOCK_DATA.notas.filter(n => n.usuario_id !== idToDelete);
                        alert('Estudiante eliminado (Simulación)');
                        renderEstudiantesTab(container); // Refrescar lista
                    }
                });
            });
        }

        function renderAsignarTab(container) {
           
            const lugares = MOCK_DATA.lugares.filter(l => l.docenteId === currentUser.id);
            const asignaturas = MOCK_DATA.asignaturas.filter(a => a.docenteId === currentUser.id);
            const estudiantes = MOCK_DATA.usuarios.filter(u => u.rol === 2);

            container.innerHTML = `
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-primary-blue">
                    <h3 class="text-xl font-semibold mb-4 text-primary-blue">Asignar Estudiantes a Cursos</h3>
                    <form id="form-asignar-estudiante" class="space-y-4">
                        <select id="select-estudiante" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Seleccione Estudiante</option>
                            ${estudiantes.map(e => `<option value="${e.id}">${e.apellidos}, ${e.nombre} (${e.email})</option>`).join('')}
                        </select>
                        <select id="select-lugar" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Seleccione Lugar Educativo</option>
                            ${lugares.map(l => `<option value="${l.id}">${l.nombre}</option>`).join('')}
                        </select>
                        <select id="select-asignatura" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Seleccione Asignatura</option>
                            ${asignaturas.map(a => `<option value="${a.id}">${a.nombre}</option>`).join('')}
                        </select>

                        <button type="submit" class="w-full bg-primary-blue hover:bg-blue-700 text-white font-bold py-2 rounded-lg transition duration-150">
                            Asignar a Curso
                        </button>
                        <div id="asignar-message" class="text-sm text-center"></div>
                    </form>

                    <h4 class="text-lg font-semibold mt-8 mb-4 text-gray-800">Asignaciones Actuales</h4>
                    <ul class="space-y-2 text-sm">
                        ${MOCK_DATA.asignaturas_estudiante.map(ae => {
                            const est = MOCK_DATA.usuarios.find(u => u.id === ae.usuario_id);
                            const lug = MOCK_DATA.lugares.find(l => l.id === ae.lugar_id);
                            const asig = MOCK_DATA.asignaturas.find(a => a.id === ae.asignatura_id);
                            return est && lug && asig ?
                                `<li class="p-3 bg-secondary-gray rounded-lg flex justify-between items-center">
                                    <span>
                                        <span class="font-bold">${est.nombre} ${est.apellidos}</span> inscrito en
                                        <span class="font-semibold">${asig.nombre}</span> en ${lug.nombre}
                                    </span>
                                    <button data-id="${ae.id}" class="text-red-500 hover:text-red-700 text-xs eliminar-asignacion">Eliminar</button>
                                </li>` : '';
                        }).join('')}
                    </ul>
                </div>
            `;

            document.getElementById('form-asignar-estudiante').addEventListener('submit', (e) => {
                e.preventDefault();
                const usuario_id = parseInt(document.getElementById('select-estudiante').value);
                const lugar_id = parseInt(document.getElementById('select-lugar').value);
                const asignatura_id = parseInt(document.getElementById('select-asignatura').value);
                const messageBox = document.getElementById('asignar-message');

                const existing = MOCK_DATA.asignaturas_estudiante.find(
                    ae => ae.usuario_id === usuario_id && ae.asignatura_id === asignatura_id
                );

                if (existing) {
                    messageBox.innerHTML = `<span class="text-red-600">Error: El estudiante ya está asignado a esta asignatura.</span>`;
                    return;
                }

                const newId = Math.max(...MOCK_DATA.asignaturas_estudiante.map(ae => ae.id)) + 1;
                const newAsignacion = { id: newId, lugar_id, asignatura_id, usuario_id };

                MOCK_DATA.asignaturas_estudiante.push(newAsignacion);
                messageBox.innerHTML = `<span class="text-green-600">Asignación realizada con éxito.</span>`;
                e.target.reset();
                renderAsignarTab(container);
            });

            document.querySelectorAll('.eliminar-asignacion').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const idToDelete = parseInt(e.target.dataset.id);
                    if (confirm(`¿Seguro que desea eliminar esta asignación?`)) {

                        MOCK_DATA.asignaturas_estudiante = MOCK_DATA.asignaturas_estudiante.filter(ae => ae.id !== idToDelete);
                        alert('Asignación eliminada (Simulación)');
                        renderAsignarTab(container); 
                    }
                });
            });
        }

        function renderNotasTab(container) {

            const asignaturasDocente = MOCK_DATA.asignaturas.filter(a => a.docenteId === currentUser.id);

            container.innerHTML = `
                <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-primary-blue">
                    <h3 class="text-xl font-semibold mb-4 text-primary-blue">Ingresar Notas</h3>
                    <div class="space-y-4">
                        <select id="select-asignatura-notas" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Seleccione Asignatura a Calificar</option>
                            ${asignaturasDocente.map(a => `<option value="${a.id}">${a.nombre} (${MOCK_DATA.lugares.find(l => l.id === a.lugarId)?.nombre})</option>`).join('')}
                        </select>
                        <div id="notas-input-area">
                            <p class="text-gray-500 text-center py-4">Seleccione una asignatura para ver la lista de estudiantes y calificar.</p>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('select-asignatura-notas').addEventListener('change', (e) => {
                const asignaturaId = parseInt(e.target.value);
                if (asignaturaId) {
                    renderEstudiantesNotas(asignaturaId);
                } else {
                    document.getElementById('notas-input-area').innerHTML = '<p class="text-gray-500 text-center py-4">Seleccione una asignatura para ver la lista de estudiantes y calificar.</p>';
                }
            });

            function renderEstudiantesNotas(asignaturaId) {
                const estudiantesInscritos = MOCK_DATA.asignaturas_estudiante
                    .filter(ae => ae.asignatura_id === asignaturaId)
                    .map(ae => MOCK_DATA.usuarios.find(u => u.id === ae.usuario_id));

                const notasInputArea = document.getElementById('notas-input-area');
                notasInputArea.innerHTML = `
                    <form id="form-ingreso-notas" class="space-y-4">
                        <select id="select-parcial" required class="w-full px-3 py-2 border rounded-lg">
                            <option value="">Seleccione Parcial</option>
                            <option value="1">1er Parcial</option>
                            <option value="2">2do Parcial</option>
                            <option value="3">Mejoramiento</option>
                        </select>
                        <div class="overflow-x-auto bg-secondary-gray p-4 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estudiante</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nota Teoría</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nota Práctica</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notas Existentes</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-calificaciones" class="bg-white divide-y divide-gray-200">
                                    ${estudiantesInscritos.map(e => {
                                        const notasEstudiante = MOCK_DATA.notas.filter(n => n.usuario_id === e.id && n.asignatura_id === asignaturaId);
                                        const notasHtml = notasEstudiante.map(n => `
                                            <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-1 px-2.5 py-0.5 rounded">
                                                P${n.parcial}: T:${n.teoria} | P:${n.practica}
                                            </span>
                                        `).join('');
                                        return `
                                            <tr>
                                                <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">${e.apellidos}, ${e.nombre}</td>
                                                <td class="px-4 py-2 whitespace-nowrap">
                                                    <input type="number" step="0.01" min="0" max="10" data-estudiante-id="${e.id}" data-type="teoria"
                                                        class="w-20 px-2 py-1 border rounded text-sm text-center nota-input">
                                                </td>
                                                <td class="px-4 py-2 whitespace-nowrap">
                                                    <input type="number" step="0.01" min="0" max="10" data-estudiante-id="${e.id}" data-type="practica"
                                                        class="w-20 px-2 py-1 border rounded text-sm text-center nota-input">
                                                </td>
                                                <td class="px-4 py-2 whitespace-nowrap text-xs">${notasHtml}</td>
                                            </tr>
                                        `;
                                    }).join('')}
                                </tbody>
                            </table>
                        </div>
                        <div id="notas-message" class="text-sm text-center"></div>
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-lg transition duration-150">
                            Guardar Calificaciones
                        </button>
                    </form>
                `;

                document.getElementById('form-ingreso-notas').addEventListener('submit', (e) => {
                    e.preventDefault();
                    const parcial = parseInt(document.getElementById('select-parcial').value);
                    const messageBox = document.getElementById('notas-message');
                    const nuevosRegistros = [];
                    let savedCount = 0;

                    if (!parcial) {
                        messageBox.innerHTML = '<span class="text-red-600">Debe seleccionar un parcial.</span>';
                        return;
                    }

                    document.querySelectorAll('.nota-input[data-type="teoria"]').forEach(inputTeoria => {
                        const estudianteId = parseInt(inputTeoria.dataset.estudianteId);
                        const teoria = parseFloat(inputTeoria.value);
                        const practicaInput = document.querySelector(`.nota-input[data-estudiante-id="${estudianteId}"][data-type="practica"]`);
                        const practica = parseFloat(practicaInput.value);

                        if (!isNaN(teoria) || !isNaN(practica)) {
                            let notaExistente = MOCK_DATA.notas.find(n =>
                                n.usuario_id === estudianteId && n.asignatura_id === asignaturaId && n.parcial === parcial
                            );

                            if (notaExistente) {
                
                                notaExistente.teoria = isNaN(teoria) ? notaExistente.teoria : teoria;
                                notaExistente.practica = isNaN(practica) ? notaExistente.practica : practica;
                            } else {
                                const newId = Math.max(...MOCK_DATA.notas.map(n => n.id), 100000) + 1;
                                MOCK_DATA.notas.push({
                                    id: newId, asignatura_id, usuario_id: estudianteId, parcial,
                                    teoria: isNaN(teoria) ? 0.00 : teoria,
                                    practica: isNaN(practica) ? 0.00 : practica,
                                });
                            }
                            savedCount++;
                        }
                    });

                    messageBox.innerHTML = `<span class="text-green-600">¡${savedCount} registros de notas guardados/actualizados!</span>`;
                    renderEstudiantesNotas(asignaturaId);
                });
            }
        }

        function renderEstudianteView() {
            headerTitle.textContent = 'Portal de Calificaciones Estudiantil';
            mainContent.className = 'section-content p-4 md:p-8';

            const estudianteId = currentUser.id;
            const asignacionesEstudiante = MOCK_DATA.asignaturas_estudiante.filter(ae => ae.usuario_id === estudianteId);

            const asignaturasConNotas = asignacionesEstudiante.map(ae => {
                const asignatura = MOCK_DATA.asignaturas.find(a => a.id === ae.asignatura_id);
                const lugar = MOCK_DATA.lugares.find(l => l.id === ae.lugar_id);
                const notas = MOCK_DATA.notas.filter(n => n.usuario_id === estudianteId && n.asignatura_id === ae.asignatura_id);

                return { asignatura, lugar, notas };
            });

            mainContent.innerHTML = `
                <div class="bg-white p-6 rounded-xl shadow-estudiante mb-8 border-l-4 border-emerald-500">
                    <h2 class="text-3xl font-bold text-emerald-600 mb-2">¡Bienvenido(a), ${currentUser.nombre} ${currentUser.apellidos}!</h2>
                    <p class="text-gray-600">Consulta aquí todas tus calificaciones de teoría y práctica.</p>
                </div>

                <h3 class="text-2xl font-semibold mb-6 text-gray-800">Mis Asignaturas y Calificaciones</h3>

                <div class="space-y-6">
                    ${asignaturasConNotas.length > 0 ? asignaturasConNotas.map(data => `
                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <h4 class="text-xl font-bold text-gray-900">${data.asignatura.nombre}</h4>
                            <p class="text-sm text-gray-500 mb-4">Lugar: ${data.lugar.nombre}</p>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 border border-gray-100">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Parcial</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nota Teoría</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nota Práctica</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Promedio Parcial</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        ${data.notas.sort((a, b) => a.parcial - b.parcial).map(nota => {
                                            const prom = ((nota.teoria + nota.practica) / 2).toFixed(2);
                                            const parcialNombre = nota.parcial === 1 ? '1er' : nota.parcial === 2 ? '2do' : 'Mejoramiento';
                                            const bgColor = nota.parcial === 3 ? 'bg-yellow-50' : 'bg-white';
                                            return `
                                                <tr class="${bgColor}">
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">${parcialNombre}</td>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">${nota.teoria.toFixed(2)}</td>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-700">${nota.practica.toFixed(2)}</td>
                                                    <td class="px-4 py-2 whitespace-nowrap text-sm font-bold ${prom >= 7.0 ? 'text-green-600' : 'text-red-600'}">
                                                        ${prom}
                                                    </td>
                                                </tr>
                                            `;
                                        }).join('')}
                                        ${data.notas.length === 0 ? '<tr><td colspan="4" class="text-center py-4 text-gray-500">Aún no hay notas registradas en esta asignatura.</td></tr>' : ''}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `).join('') : `
                        <div class="p-6 bg-yellow-100 border border-yellow-300 rounded-lg text-yellow-800">
                            No estás inscrito en ninguna asignatura. Contacta a tu docente.
                        </div>
                    `}
                </div>
            `;
        }

        function renderApp() {
            if (!currentUser) {
                renderLogin();
                return;
            }

         
            headerNav.classList.remove('hidden');
            userInfo.textContent = `Usuario: ${currentUser.nombre} (${currentUser.rol === 1 ? 'DOCENTE' : 'ESTUDIANTE'})`;
            document.getElementById('app').classList.remove('shadow-docente', 'shadow-estudiante');
            document.getElementById('app').classList.add(currentUser.rol === 1 ? 'shadow-docente' : 'shadow-estudiante');

            if (currentUser.rol === 1) {
                renderDocenteDashboard();
            } else if (currentUser.rol === 2) {
                renderEstudianteView();
            } else {
               
                handleLogout();
            }
        }

        function handleLogout() {
            currentUser = null;
            localStorage.removeItem('currentUser');
            renderApp();
            document.getElementById('header-title').textContent = 'Sistema de Calificaciones';
        }

        document.addEventListener('DOMContentLoaded', () => {
            const storedUser = localStorage.getItem('currentUser');
            if (storedUser) {
                try {
                    currentUser = JSON.parse(storedUser);
                } catch (e) {
                    console.error("Error al parsear el usuario almacenado:", e);
                    localStorage.removeItem('currentUser');
                }
            }
            document.getElementById('logout-btn').addEventListener('click', handleLogout);
            renderApp();
        });

    </script>
</body>
</html>