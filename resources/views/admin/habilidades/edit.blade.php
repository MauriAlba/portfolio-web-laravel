<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nueva Habilidad
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('habilidades.update', $habilidad) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label class="block font-medium mb-2">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="border rounded w-full p-2"
                            required
                            value="{{ $habilidad->nombre }}"
                        >

                    </div>

                    <div class="mb-4">

                        <label class="block font-medium mb-2">
                            Porcentaje
                        </label>

                        <input
                            type="number"
                            name="porcentaje"
                            min="0"
                            max="100"
                            class="border rounded w-full p-2"
                            required
                            value="{{ $habilidad->porcentaje }}"
                        >

                    </div>

                    <button
                        class="btn btn-primary">

                        Guardar

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>