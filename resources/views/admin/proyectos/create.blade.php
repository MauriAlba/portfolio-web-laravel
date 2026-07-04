<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nuevo Proyecto
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form
                    action="{{ route('proyectos.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="border w-full p-2" required>
                    </div>

                    <div class="mb-4">
                        <label>Descripción</label>
                        <textarea name="descripcion" class="border w-full p-2"></textarea>
                    </div>

                    <div class="mb-4">
                        <label>Imagen</label>
                        <input type="file" name="imagen" class="border w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label>URL Demo</label>
                        <input type="url" name="url_demo" class="border w-full p-2">
                    </div>

                    <div class="mb-4">
                        <label>URL GitHub</label>
                        <input type="url" name="url_github" class="border w-full p-2">
                    </div>

                    <button class="btn btn-primary">
                        Guardar
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>