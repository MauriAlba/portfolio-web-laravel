<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Proyecto
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('proyectos.update', $proyecto) }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- Nombre --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            value="{{ old('nombre', $proyecto->nombre) }}"
                            class="border rounded w-full p-2"
                            required>
                    </div>

                    {{-- Descripción --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Descripción
                        </label>

                        <textarea
                            name="descripcion"
                            class="border rounded w-full p-2"
                            rows="4">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                    </div>

                    {{-- Imagen actual --}}
                    @if($proyecto->imagen)
                        <div class="mb-4">
                            <label class="block font-medium mb-2">
                                Imagen Actual
                            </label>

                            <img
                                src="{{ asset('storage/' . $proyecto->imagen) }}"
                                alt="{{ $proyecto->nombre }}"
                                class="w-64 border rounded">
                        </div>
                    @endif

                    {{-- Nueva imagen --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Reemplazar Imagen
                        </label>

                        <input
                            type="file"
                            name="imagen"
                            class="border rounded w-full p-2">
                    </div>

                    {{-- URL Demo --}}
                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            URL Demo
                        </label>

                        <input
                            type="url"
                            name="url_demo"
                            value="{{ old('url_demo', $proyecto->url_demo) }}"
                            class="border rounded w-full p-2">
                    </div>

                    {{-- URL GitHub --}}
                    <div class="mb-6">
                        <label class="block font-medium mb-2">
                            URL GitHub
                        </label>

                        <input
                            type="url"
                            name="url_github"
                            value="{{ old('url_github', $proyecto->url_github) }}"
                            class="border rounded w-full p-2">
                    </div>

                    <div class="flex gap-3">

                        <button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">

                            Actualizar

                        </button>

                        <a
                            href="{{ route('proyectos.index') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">

                            Cancelar

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>