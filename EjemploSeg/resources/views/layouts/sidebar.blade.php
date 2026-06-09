<!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EjemploSeg@yield('title', 'Dashboard')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 font-sans antialiased">
        <aside class="w-64 bg-whiteshadow-mdflex-shrink-0 min-h-screen">
<divclass="p-4">
<h3 class="text-gray-500 text-xsfont-semibolduppercasetracking-widermb-2">Navegación</h3>
<ulclass="space-y-2">
<li>
<a href="{{ route('intereses.create') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-800 roundedtransition">
Crear Interés
</a>
</li>
<li>
<a href="{{ route('personas.create') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-800 roundedtransition">
Crear Persona
</a>
            </li>
                </ul>
<h3 class="text-gray-500 text-xsfont-semibolduppercasetracking-widermt-6 mb-2">Seguridad</h3>
        <ulclass="space-y-2">
                    <li>
                            <a href="{{ route('usuarios.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-blue-100 hover:text-blue-800 roundedtransition">Gestión de Usuarios
                        </a>
                    </li>
                </ul>
            </div>
        </aside>
    </body>
</html>
