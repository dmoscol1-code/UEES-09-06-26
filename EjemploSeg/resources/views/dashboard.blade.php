<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<!--Mensaje de bienvenida -->
<divclass="mb-6">
<h1 class="text-3xl font-boldtext-gray-800">¡Bienvenido, {{ Auth::user()->name}}!</h1>
<p class="text-gray-600 mt-2">Panel de control del sistema EjemploSeg</p>
</div>
<!--Tarjetas de estadísticas -->
<divclass="gridgrid-cols-1 md:grid-cols-3 gap-6 mb-8">
<!--Total de Personas -->
<divclass="bg-whiterounded-lgshadow-mdp-6 border-l-4 border-blue-500">
<divclass="flexitems-center justify-between">
<div>
<p class="text-gray-500 text-smfont-medium">Total de Personas</p>
<p class="text-3xl font-boldtext-gray-800 mt-2">{{ $totalPersonas}}</p>
</div>
<divclass="text-blue-500">
<svgclass="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<pathstroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
</svg>
</div>
</div>
</div>
<!--Total de Intereses -->
<divclass="bg-whiterounded-lgshadow-mdp-6 border-l-4 border-green-500">
<divclass="flexitems-center justify-between">
<div>
<p class="text-gray-500 text-smfont-medium">Total de Intereses</p>
<p class="text-3xl font-boldtext-gray-800 mt-2">{{ $totalIntereses}}</p>
</div>
<divclass="text-green-500">
<svgclass="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<pathstroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
</svg>
</div>
</div>
</div>
<!--Total de Usuarios -->
<divclass="bg-whiterounded-lgshadow-mdp-6 border-l-4 border-purple-500">
<divclass="flexitems-center justify-between">
<div>
<p class="text-gray-500 text-smfont-medium">Usuarios Registrados</p>
<p class="text-3xl font-boldtext-gray-800 mt-2">{{ $totalUsuarios}}</p>
</div>
<divclass="text-purple-500">
<svgclass="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<pathstroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
</svg>
</div>
</div>
</div>
    </div>
</x-app-layout>
