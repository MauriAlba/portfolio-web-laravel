<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel de Administración
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Experiencias -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-bold">💼 Experiencias</h3>
                    <p class="text-gray-600 mb-4">
                        Gestiona tu experiencia laboral.
                    </p>

                    <a
                        href="{{ route('experiencias.index') }}"
                        class="text-indigo-600 hover:text-indigo-900">
                        Administrar →
                    </a>
                </div>

                <!-- Educación -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-bold">🎓 Educación</h3>
                    <p class="text-gray-600 mb-4">
                        Gestiona tu formación académica.
                    </p>

                    <a
                        href="{{ route('educaciones.index') }}"
                        class="text-indigo-600 hover:text-indigo-900">
                        Administrar →
                    </a>
                </div>

                <!-- Habilidades -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-bold">🛠️ Habilidades</h3>
                    <p class="text-gray-600 mb-4">
                        Gestiona tus habilidades.
                    </p>

                    @if(Route::has('habilidades.index'))
                        <a
                            href="{{ route('habilidades.index') }}"
                            class="text-indigo-600 hover:text-indigo-900">
                            Administrar →
                        </a>
                    @else
                        <span class="text-gray-400">
                            Próximamente
                        </span>
                    @endif
                </div>

                <!-- Proyectos -->
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-bold">📁 Proyectos</h3>
                    <p class="text-gray-600 mb-4">
                        Gestiona tus proyectos.
                    </p>

                    @if(Route::has('proyectos.index'))
                        <a
                            href="{{ route('proyectos.index') }}"
                            class="text-indigo-600 hover:text-indigo-900">
                            Administrar →
                        </a>
                    @else
                        <span class="text-gray-400">
                            Próximamente
                        </span>
                    @endif
                </div>

                <!-- Portfolio Público -->
                <div class="bg-white shadow-sm rounded-lg p-6 md:col-span-2">
                    <h3 class="text-lg font-bold">🌐 Portfolio Público</h3>
                    <p class="text-gray-600 mb-4">
                        Ver cómo se muestra tu portfolio.
                    </p>

                    <a
                        href="{{ url('/') }}"
                        target="_blank"
                        class="text-indigo-600 hover:text-indigo-900">
                        Abrir Portfolio →
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>