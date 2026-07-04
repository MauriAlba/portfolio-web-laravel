<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Habilidades
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between mb-6">

                    <h3 class="text-lg font-bold">
                        Lista de Habilidades
                    </h3>

                    <a
                        href="{{ route('habilidades.create') }}"
                        class="btn btn-primary">

                        Nueva Habilidad

                    </a>

                </div>

                <table class="min-w-full">

                    <thead>
                        <tr>
                            <th class="text-left p-2">Nombre</th>
                            <th class="text-left p-2">Porcentaje</th>
                            <th class="text-left p-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($habilidades as $habilidad)

                            <tr class="border-t">

                                <td class="p-2">
                                    {{ $habilidad->nombre }}
                                </td>

                                <td class="p-2">
                                    {{ $habilidad->porcentaje }}%
                                </td>

                                <td class="p-2">

                                    <a
                                        href="{{ route('habilidades.edit', $habilidad) }}"
                                        class="text-blue-600">

                                        Editar

                                    </a>

                                    |

                                    <form
                                        action="{{ route('habilidades.destroy', $habilidad) }}"
                                        method="POST"
                                        class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="text-red-600"
                                            onclick="return confirm('¿Eliminar habilidad?')">

                                            Eliminar

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="p-2">
                                    No hay habilidades registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>