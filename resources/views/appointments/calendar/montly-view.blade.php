<div class="monthly-grid">
    <!-- Encabezados de días -->
    <div class="day-header">Lun</div>
    <div class="day-header">Mar</div>
    <div class="day-header">Mié</div>
    <div class="day-header">Jue</div>
    <div class="day-header">Vie</div>
    <div class="day-header">Sáb</div>
    <div class="day-header">Dom</div>

    <!-- Días del mes -->
    @foreach($calendarData as $week)
        @foreach($week as $day)

            <div class="day-cell {{ !$day['isCurrentMonth'] ? 'other-month' : '' }} {{ $day['isToday'] ? 'today' : '' }}"
                 wire:click="openModal('{{ $day['date']->format('Y-m-d') }}')">
                <div class="day-number">{{ $day['date']->day }}</div>

                @foreach($day['appointments'] as $index => $appointment)
                    @if($index < 3)
                        <div class="appointment appointment-{{ $appointment['status'] }}" style="top: {{ 20 + ($index * 16) }}px;"
                             wire:click.stop="editAppointment({{ $appointment['id'] }})">
                            <div style="font-weight: 600; font-size: 10px;">{{ date('H:i', strtotime($appointment['start'])) }} - {{ date('H:i', strtotime($appointment['end'])) }}</div>
                            <div style="font-size: 10px;font-weight: bold">😷 {{ $appointment['patient']['name'] }} @if($appointment['patient_category'] ?? null)
<span class="badge" style="background-color: {{ $appointment['patient_category']['color'] ?? '#6c757d' }}; font-size: 8px;">{{ $appointment['patient_category']['name'] }}</span>
@endif</div>
                            <div style="font-size: 9px; opacity: 0.9;">👨‍ {{ $appointment['practitioner']['name'] }}  @if($appointment['assistant']['first_name'] ?? null) <br/> 👩‍💼 {{ $appointment['assistant']['first_name'] ?? 'N/A' }} {{ $appointment['assistant']['last_name'] ?? 'N/A' }} @endif</div>
                        </div>
                    @endif
                @endforeach

                @if(count($day['appointments']) > 3)
                    <div style="position: absolute; bottom: 2px; right: 4px; font-size: 10px; color: #666;">
                        +{{ count($day['appointments']) - 3 }} más
                    </div>
                @endif
            </div>
        @endforeach
    @endforeach
</div>
