<!-- Leyenda -->
<style>
    .legend-items {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
    }
    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
</style>
<div class="timeline-legend">
    <div class="legend-items det-cal">
        <div class="legend-item">
            <div class="legend-dot" style="background: #007bff; box-shadow: 0 0 10px rgba(0, 123, 255, 0.6);"></div>
            <span>Próxima Cita</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot" style="background: #6f42c1;"></div>
            <span>Próximos 15 min</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot" style="background: #dc3545;"></div>
            <span>Retrasada</span>
        </div>
        |
        <div class="legend-item">
            <div class="legend-dot" style="background: #{{\App\Enums\AppointmentStatusEnum::Pending->color()}}"></div>
            <span>{{\App\Enums\AppointmentStatusEnum::Pending->label()}}</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot" style="background: #{{\App\Enums\AppointmentStatusEnum::Booked->color()}};"></div>
            <span>{{\App\Enums\AppointmentStatusEnum::Booked->label()}}</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot" style="background: #{{\App\Enums\AppointmentStatusEnum::Arrived->color()}};"></div>
            <span>{{\App\Enums\AppointmentStatusEnum::Arrived->label()}}</span>
        </div>
        <div class="legend-item">
            <div class="legend-dot" style="background: #{{\App\Enums\AppointmentStatusEnum::CheckedIn->color()}};"></div>
            <span>{{\App\Enums\AppointmentStatusEnum::CheckedIn->label()}}</span>
        </div>

        <div class="legend-item">
            <div class="legend-dot" style="background: #{{\App\Enums\AppointmentStatusEnum::Fulfilled->color()}};"></div>
            <span>{{\App\Enums\AppointmentStatusEnum::Fulfilled->label()}}</span>
        </div>
    </div>
</div>
