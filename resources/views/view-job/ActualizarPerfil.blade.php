<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Currículum Vitae') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">


<!-- RECOMENDACION: APLICAR VALIDACIONES EN EL CONTROLADOR FORMULARIO PARA ASEGURAR CONSISTENCIA DE DATOS-->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @include('view-job.Formulario')
            </div>


        </div>
    </div>
</x-app-layout>

@include('Footer')
