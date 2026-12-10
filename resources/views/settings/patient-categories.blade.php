<x-app-layout>
    <div class="page-wrapper">
        <div class="content">
            <!-- Page Header -->
            @component('components.page-header')
                @slot('title')
                    Categorías de Pacientes
                @endslot
                @slot('li_1')
                    <a href="{{ route('dash') }}">Inicio</a>
                @endslot
                @slot('li_2')
                    Configuración
                @endslot
                @slot('li_3')
                    Categorías de Pacientes
                @endslot
            @endcomponent
            <!-- /Page Header -->

            @livewire('settings.patient-category-settings')

        </div>
    </div>
</x-app-layout>
