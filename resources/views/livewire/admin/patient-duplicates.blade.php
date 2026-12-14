<div class="page-wrapper">
    <div class="content">
        @component('components.page-header')
            @slot('title')
                Admin
            @endslot
            @slot('li_1')
                Pacientes duplicados
            @endslot
        @endcomponent

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-4">
                    Pacientes con el mismo nombre y fecha de nacimiento. Seleccione el registro válido y fusione los demás en él.
                    Los registros fusionados se eliminan lógicamente (soft delete) y sus datos pasan al paciente válido.
                </p>

                @forelse ($groups as $groupId => $patients)
                    <div class="border rounded mb-4" wire:key="group-{{ $groupId }}">
                        <div class="p-3 bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $patients->first()->name }}</strong>
                                <span class="text-muted ms-2">Nacimiento: {{ $patients->first()->birth_date }}</span>
                            </div>
                            <button type="button"
                                class="btn btn-primary btn-sm"
                                wire:click="mergeGroup('{{ $groupId }}')"
                                wire:confirm="Se fusionarán los demás registros en el seleccionado y se eliminarán lógicamente. ¿Continuar?"
                                wire:loading.attr="disabled">
                                Fusionar en el seleccionado
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Válido</th>
                                        <th>ID</th>
                                        <th>Identificador</th>
                                        <th>Correo</th>
                                        <th>WhatsApp</th>
                                        <th>Citas</th>
                                        <th>Consultas</th>
                                        <th>Creado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($patients as $patient)
                                        <tr>
                                            <td>
                                                <input type="radio"
                                                    name="primary-{{ $groupId }}"
                                                    value="{{ $patient->id }}"
                                                    wire:model="primarySelections.{{ $groupId }}">
                                            </td>
                                            <td>{{ $patient->id }}</td>
                                            <td>{{ $patient->identifier }}</td>
                                            <td>{{ $patient->email }}</td>
                                            <td>{{ $patient->whatsapp_phone }}</td>
                                            <td>{{ $patient->appointments_count }}</td>
                                            <td>{{ $patient->encounters_count }}</td>
                                            <td>{{ $patient->created_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <p class="mb-0">No se encontraron pacientes duplicados.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
