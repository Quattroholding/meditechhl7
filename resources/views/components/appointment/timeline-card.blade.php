@props(['appointment', 'status', 'isNext' => false, 'compact' => false])

@php
    $appModel = \App\Models\Appointment::find($appointment['id']);
@endphp

        <div class="timeline-item {{ $status }} {{ $isNext ? 'next-appointment-pulse' : '' }}" wire:click="editAppointment({{ $appointment['id'] }})" style="width: 100%">

            @if($compact)
                <div class="fw-bold mb-1" style="color: #667eea; font-size: 14px;">
                    🕒 {{ $appointment['formatted_start_time'] ?? $appointment['formatted_time'] ?? '' }}
                </div>
            @else
                <div class="timeline-time">

                    {{ $appointment['formatted_start_time'] ?? $appointment['formatted_time'] ?? '' }}
                </div>
            @endif

            <div class="appointment-header">
                <div class="appointment-patient">
                    @php
                        $patient = isset($appointment['patient']['id']) ? \App\Models\Patient::find($appointment['patient']['id']) : null;
                    @endphp
                    {!! $patient ? $patient->profile_name_category_badge : ($appointment['patient']['name'] ?? 'Paciente no encontrado') !!}

                </div>
                <div class="appointment-status-badge" style="background:
                    @if($status === 'next') #007bff
                    @elseif($status === 'current') #ffc107
                    @elseif($status === 'pending') #408f2d
                    @elseif($status === 'fulfilled') #34495e
                    @elseif($status === 'overdue') #dc3545
                    @elseif($status === 'upcoming') #6f42c1
                    @elseif($status === 'cancelled') #6c757d
                    @else #17a2b8 @endif; color: white;">
                    @if($status === 'next') 🔔 PRÓXIMA
                    @elseif($status === 'pending') 🕐 PENDIENTE DE CONFIRMACION
                    @elseif($status === 'current') ⏱️ EN PROGRESO
                    @elseif($status === 'checked-in') 🏥 CONSULTA EN CURSO
                    @elseif($status === 'fulfilled') ✅ {{ $appModel->status->label() }}
                    @elseif($status === 'overdue') ⚠️ RETRASADA
                    @elseif($status === 'upcoming') 🕐 PRÓXIMA (15min)
                    @elseif($status === 'cancelled') ❌ CANCELADA
                    @else 📅 PROGRAMADA @endif
                </div>
            </div>

            <div class="appointment-details {{ $compact ? 'appointment-details-compact' : '' }}">
                <div>
                    <div class="appointment-doctor">
                        👨‍⚕️ {{ $appointment['practitioner']['name'] ?? 'Doctor no asignado' }}
                        @if($appModel->consultation_type === 'virtual')
                            <span style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; margin-left: 8px;">
                                🎥 VIRTUAL
                            </span>
                        @endif
                    </div>

                    @if($appointment['assistant']['first_name'] ?? null)
                        <div class="appointment-doctor" style="font-size: 14px; margin-top: 5px; color: #7f8c8d;">
                            👩‍💼 Asistente: {{ $appointment['assistant']['first_name'] ?? 'N/A' }} {{ $appointment['assistant']['last_name'] ?? 'N/A' }}
                        </div>
                    @endif
                    <div class="appointment-specialty">
                        {{ $appointment['medical_speciality']['name'] ?? 'Especialidad no asignada' }}
                        @if($appointment['consulting_room'])
                          -   🏥 {{ $appointment['consulting_room']['name'] ?? 'Consultorio no asignado' }}
                        @endif

                    </div>
                </div>
                @if(! $compact)
                    <div class="appointment-contact">
                        @if(isset($appointment['patient']['phone']) && $appointment['patient']['phone'])
                            <div class="appointment-phone">
                                📞 {{ $appointment['patient']['phone'] }}
                            </div>
                        @endif
                        <div class="appointment-duration">
                            ⏱️ {{ $appointment['minutes_duration'] }} minutos
                        </div>
                    </div>
                @endif
            </div>
            @if(! $compact && ($appointment['service_type'] || $appointment['description']))
                <div class="row">
                    <div class="col-6 col-xs-12">
                        <div class="appointment-reason">
                            <strong>{{__('appointment.service_type')}}:</strong> {{ $appointment['service_type'] }}
                        </div>
                    </div>
                    <div class="col-6 col-xs-12">
                        <div class="appointment-reason">
                            <strong>{{__('appointment.reason')}}:</strong> {{ $appointment['description'] }}
                        </div>
                    </div>
                </div>
            @endif

            <div class="appointment-actions">
                @if(auth()->user()->can('arrived',$appModel))
                    <button wire:click.stop="updateStatus({{ $appointment['id'] }}, 'arrived')" class="action-btn btn-start">
                        🚪 Registrar Llegada
                    </button>
                @endif

                @if(auth()->user()->can('checked_in',$appModel))
                    <button wire:click.stop="updateStatus({{ $appointment['id'] }}, 'checked-in')" class="action-btn btn-start">
                        ▶️ Iniciar
                    </button>
                @endif


                @if(auth()->user()->can('viewConsultation',$appModel))
                    <a href="{{route('consultation.show',$appointment['id'])}}" class="action-btn btn-start">
                        @if($appModel->encounter) <i class="fa fa-edit"></i> {{__('Editar Consulta')}} @else ✏️ {{__(' Llenar Consulta')}}@endif
                    </a>
                @endif
                {{--}}
                @if(auth()->user()->can('cancelled',$appModel))
                    <button wire:click.stop="updateStatus({{ $appointment['id'] }}, 'cancelled')"  class="action-btn btn-cancel">
                        ❌ Cancelar
                    </button>
                @endif
                {{--}}

                @if(auth()->user()->can('noshow',$appModel))
                    <button wire:click.stop="updateStatus({{ $appointment['id'] }}, 'noshow')"  class="action-btn btn-cancel">
                        👻 No aparecio
                    </button>
                @endif

            </div>
        </div>
