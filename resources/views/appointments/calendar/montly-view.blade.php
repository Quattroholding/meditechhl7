<div class="row g-3">
    @include('appointments.calendar.partials.leyend')
    <div class="col-md-8">
        <div class="monthly-grid">
    <!-- Encabezados de días -->
    <div class="day-header">Lun</div>
    <div class="day-header">Mar</div>
    <div class="day-header">Mié</div>
    <div class="day-header">Jue</div>
    <div class="day-header">Vie</div>
    <div class="day-header">Sáb</div>
    <div class="day-header">Dom</div>

    <!-- Días del mes: contador de citas por categoría (o total si no hay categorías) -->
    @foreach($calendarData as $week)
        @foreach($week as $day)
            @php
                $activeAppointments = collect($day['appointments'])->where('status', '!=', 'cancelled');
                $countsByCategory = $activeAppointments->groupBy(fn ($appointment) => $appointment['patient_category']['name'] ?? 'Sin categoría');
            @endphp

            <div class="day-cell {{ !$day['isCurrentMonth'] ? 'other-month' : '' }} {{ $day['isToday'] ? 'today' : '' }} {{ $selectedCategoryDay === $day['date']->format('Y-m-d') ? 'selected' : '' }}"
                 wire:click="selectCategoryDay('{{ $day['date']->format('Y-m-d') }}')"
                 style="cursor: pointer;">
                <div class="day-number">{{ $day['date']->day }}</div>

                @if($this->hasPatientCategories)
                    @foreach($countsByCategory as $categoryName => $items)
                        <div class="badge mb-1 d-block text-start" style="background-color: {{ $items->first()['patient_category']['color'] ?? '#adb5bd' }}; font-size: 10px;">
                            {{ $categoryName }}: {{ $items->count() }}
                        </div>
                    @endforeach

                    @if($activeAppointments->isNotEmpty())
                        <div style="font-size: 10px; color: #666;">Total: {{ $activeAppointments->count() }}</div>
                    @endif
                @elseif($activeAppointments->isNotEmpty())
                    <div class="badge mb-1 d-block text-start" style="background-color: #6c757d; font-size: 10px;">
                        Citas: {{ $activeAppointments->count() }}
                    </div>
                @endif
            </div>
        @endforeach
    @endforeach
</div>
    </div>

    <div class="col-md-4">
        <div class="card p-2 h-100" style="position: sticky; top: 10px; max-height: 80vh; overflow-y: auto;border: 1px solid #e9ecef;background: rgba(12, 149, 71, 0.1); ">
            @if($selectedCategoryDay)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong class="small">{{ \Carbon\Carbon::parse($selectedCategoryDay)->format('d/m/Y') }}</strong>
                    <button type="button" wire:click="selectCategoryDay('{{ $selectedCategoryDay }}')" class="btn btn-sm btn-outline-secondary py-0 px-1">&times;</button>
                </div>

                @forelse($this->selectedCategoryAppointments as $appointment)
                    <div class="mb-2">
                        <x-appointment.timeline-card :appointment="$appointment" :status="$this->getAppointmentStatus($appointment)" :compact="true" />
                        {{--}}
                        @if(in_array($appointment['status'], ['booked', 'proposed']))
                            <button type="button" wire:click="updateStatus({{ $appointment['id'] }}, 'cancelled')" class="btn btn-sm btn-danger w-100 mt-1">Cancelar cita</button>
                        @endif
                        {{--}}
                    </div>
                @empty
                    <p class="text-muted small mb-0">No hay citas activas este día.</p>
                @endforelse
            @else
                <p class="text-muted small mb-0">Selecciona un día para ver sus citas.</p>
            @endif
        </div>
    </div>
</div>
