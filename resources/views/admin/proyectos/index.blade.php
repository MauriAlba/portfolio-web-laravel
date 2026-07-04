<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Proyectos
        </h2>
    </x-slot>

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3>
                Lista de Proyectos
            </h3>

            <a
                href="{{ route('proyectos.create') }}"
                class="btn btn-primary">

                Nuevo Proyecto

            </a>

        </div>

        <table class="table table-bordered">

            <thead>
                <tr>
                    <th class="text-left p-2">Nombre</th>
                    <th class="text-left p-2">Imagen</th>
                    <th class="text-left p-2">Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($proyectos as $proyecto)

                    <tr>

                        <td>
                            {{ $proyecto->nombre }}
                        </td>

                        <td>

                        <td>
                            {{ $proyecto->imagen }}
                        </td>

                        <td>
                            {{ $proyecto->imagen }}
                        </td>

                            @if($proyecto->imagen)

                                <img
                                    src="{{ asset('storage/'.$proyecto->imagen) }}"
                                    width="120">

                            @else

                                Sin imagen

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('proyectos.edit', $proyecto) }}"
                            class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            |

                            <form action="{{ route('proyectos.destroy', $proyecto) }}"
                                method="POST"
                                class="inline">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar proyecto?')">
                                    Eliminar
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="p-2">
                            No hay proyectos registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        

        

    </div>

</x-app-layout>