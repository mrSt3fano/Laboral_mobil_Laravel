<x-app-layout>
    <x-slot name="header">

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

           <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @include('view-job.LecturaIA')
            </div>




        </div>
    </div>
</x-app-layout>

@include('Footer')
