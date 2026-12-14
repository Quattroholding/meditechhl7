<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <li class="menu-title">{{ __('menu.title') }}</li>
                @can('dashboard.admin')
                    <li class="menu-side">
                        <a class="{{ Request::is('dashboard') ? 'active' : '' }}"  href="{{ route('admin.dashboard') }}"><span class="menu-side" >
                            <i class="fa fa-chart-bar"></i></span>
                            <span> {{ __('menu.dashboard') }} </span>
                        </a>
                    </li>
                @endcan
                @can('dashboard.doctor')
                    <li class="menu-side">
                        <a class="{{ Request::is('dashboard/doctor') ? 'active' : '' }}"  href="{{ route('doctor.dashboard') }}"><span class="menu-side" >
                                <i class="fa fa-chart-bar"></i></span>
                            <span> {{ __('menu.dashboard') }} </span>
                        </a>
                    </li>
                @endcan
                @can('dashboard.patient')
                <li>
                    <a class="{{ Request::is('dashboard/patient') ? 'active' : '' }}"  href="{{ route('patient.dashboard') }}">
                        <span class="menu-side"> <i class="fa fa-chart-bar"></i></span>&nbsp;
                        <span>{{ __('menu.dashboard') }}</span>
                    </a>
                </li>
                @endcan
                @can('dashboard.client')
                <li class="menu-side">
                    <a class="{{ Request::is('dashboard/client') ? 'active' : '' }}"  href="{{ route('client.dashboard') }}"><span class="menu-side" >
                            <i class="fa fa-chart-bar"></i></span>
                        <span> {{ __('menu.dashboard') }} </span>
                    </a>
                </li>
                @endcan
                @can('dashboard.assistence')
                    <li class="menu-side">
                        <a class="{{ Request::is('dashboard/assistence') ? 'active' : '' }}"  href="{{ route('assistence.dashboard') }}"><span class="menu-side" >
                            <i class="fa fa-chart-bar"></i></span>
                            <span> {{ __('menu.dashboard') }} </span>
                        </a>
                    </li>
                @endcan
                @can('dashboard.accounting')
                    <li class="menu-side">
                        <a class="{{ Request::is('dashboard/accounting') ? 'active' : '' }}"  href="{{ route('accounting.dashboard') }}"><span class="menu-side" >
                            <i class="fa fa-chart-bar"></i></span>
                            <span> {{ __('menu.dashboard') }} </span>
                        </a>
                    </li>
                @endcan
                @can('dashboard.accounting-client')
                    <li class="menu-side">
                        <a class="{{ Request::is('dashboard/accounting-client') ? 'active' : '' }}"  href="{{ route('accounting-client.dashboard') }}"><span class="menu-side" >
                            <i class="fa fa-chart-bar"></i></span>
                            <span> Dashboard Financiero </span>
                        </a>
                    </li>
                @endcan

                <!-- MÓDULO FINANCIERO - Solo para contabilidad_client -->
                @canany(['cost-centers.view', 'accounting.view', 'receivables.view', 'payables.view', 'treasury.view', 'accounting.reports.view'])
                <li class="menu-title">Finanzas & Contabilidad</li>

                <!-- Centros de Costos -->
                @can('cost-centers.view')
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-building"></i></span>
                        <span>Centros de Costo</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('finance/cost-centers') ? 'active' : '' }}" href="{{route('finance.cost-centers.index')}}">Listar Centros</a></li>
                        @can('cost-centers.create')
                        <li><a class="{{ Request::is('finance/cost-centers/create') ? 'active' : '' }}" href="{{route('finance.cost-centers.create')}}">Crear Centro</a></li>
                        @endcan
                    </ul>
                </li>
                @endcan

                <!-- Contabilidad -->
                @canany(['accounting.view', 'accounting.entries.view', 'accounting.accounts.manage', 'accounting.reports.view'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-calculator"></i></span>
                        <span>Contabilidad</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('accounting.view')
                        <li><a class="{{ Request::is('accounting/accounts') ? 'active' : '' }}" href="{{route('accounting.accounts')}}">Plan de Cuentas</a></li>
                        @endcan
                        @can('accounting.entries.view')
                        <li><a class="{{ Request::is('accounting/journal-entries') ? 'active' : '' }}" href="{{route('accounting.journal-entries')}}">Asientos Contables</a></li>
                        @endcan
                        @can('accounting.reports.view')
                        <li class="submenu-title">
                            <a href="javascript:;"><span>Reportes</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a href="{{route('accounting.reports.trial-balance')}}">Balance de Comprobación</a></li>
                                <li><a href="{{route('accounting.reports.balance-sheet')}}">Balance General</a></li>
                                <li><a href="{{route('accounting.reports.income-statement')}}">Estado de Resultados</a></li>
                            </ul>
                        </li>
                        @endcan
                        @can('accounting.periods.manage')
                        <li><a class="{{ Request::is('accounting/periods') ? 'active' : '' }}" href="{{route('accounting.periods.index')}}">Períodos Contables</a></li>
                        @endcan
                        @can('accounting.config.manage')
                        <li><a class="{{ Request::is('accounting/config/rules') ? 'active' : '' }}" href="{{route('accounting.config.rules')}}">Configurar Reglas</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                <!-- Cuentas por Cobrar -->
                @canany(['receivables.view', 'receivables.manage'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-file-invoice-dollar"></i></span>
                        <span>Cuentas por Cobrar</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('receivables.view')
                        <li><a class="{{ Request::is('finance/receivables') ? 'active' : '' }}" href="{{route('finance.receivables.index')}}">Listar CxC</a></li>
                        <li><a class="{{ Request::is('finance/receivables/aging-report') ? 'active' : '' }}" href="{{route('finance.receivables.aging-report')}}">Reporte de Antigüedad</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                <!-- Cuentas por Pagar -->
                @canany(['payables.view', 'payables.suppliers.manage', 'payables.invoices.create'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-receipt"></i></span>
                        <span>Cuentas por Pagar</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('payables.suppliers.manage')
                        <li><a class="{{ Request::is('finance/payables/suppliers') ? 'active' : '' }}" href="{{route('finance.payables.suppliers.index')}}">Proveedores</a></li>
                        @endcan
                        @can('payables.view')
                        <li><a class="{{ Request::is('finance/payables/invoices') ? 'active' : '' }}" href="{{route('finance.payables.invoices.index')}}">Facturas de Proveedor</a></li>
                        <li><a class="{{ Request::is('finance/payables/aging-report') ? 'active' : '' }}" href="{{route('finance.payables.aging-report')}}">Reporte de Antigüedad</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                <!-- Tesorería mejorado con Cash Flow -->
                @canany(['treasury.view', 'treasury.banks.manage', 'treasury.cash-registers.manage', 'treasury.movements.view', 'treasury.reports.view'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-money-bill-wave"></i></span>
                        <span>Tesorería</span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('treasury.banks.manage')
                        <li><a class="{{ Request::is('treasury/banks') ? 'active' : '' }}" href="{{route('treasury.banks.index')}}">Bancos</a></li>
                        @endcan
                        @can('treasury.cash-registers.manage')
                        <li><a class="{{ Request::is('treasury/cash-registers') ? 'active' : '' }}" href="{{route('treasury.cash-registers.index')}}">Cajas</a></li>
                        @endcan
                        @can('treasury.view')
                        <li><a class="{{ Request::is('treasury/movements') ? 'active' : '' }}" href="{{route('treasury.movements.index')}}">Movimientos</a></li>
                        @endcan
                        @can('treasury.reports.view')
                        <li class="submenu-title">
                            <a href="javascript:;"><span>Reportes</span> <span class="menu-arrow"></span></a>
                            <ul style="display: none;">
                                <li><a href="{{route('treasury.reports.cash-flow')}}">Flujo de Caja</a></li>
                            </ul>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                @endcanany

                @canany(['clients.view', 'clients.create', 'branches.view', 'branches.create'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side primary">
                            <i class="fa fa-location"></i></span>
                            <span> {{ __('client.locations') }} </span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        @can('clients.view')
                        <li><a class="{{ Request::is('clients') ? 'active' : '' }}" href="{{ route('client.index') }}">{{ __('generic.list') }} {{ __('client.titles') }}  </a></li>
                        @endcan
                        @can('clients.create')
                        <li><a class="{{ Request::is('clients/create') ? 'active' : '' }}"   href="{{ route('client.create') }}">{{ __('generic.create') }} {{ __('client.title') }}</a></li>
                        @endcan
                        @can('branches.view')
                        <li><a class="{{ Request::is('clients/branch') ? 'active' : '' }}"   href="{{ route('client.branch.index') }}">{{ __('generic.list') }} {{ __('client.branches') }}</a></li>
                        @endcan
                        @can('rooms.view')
                        <li><a class="{{ Request::is('clients/consulting_rooms') ? 'active' : '' }}"   href="{{ route('client.room.index') }}">{{ __('generic.list') }} {{ __('client.rooms') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @canany(['practitioners.view','practitioners.create'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-user-md"></i></span>
                        <span>{{ __('doctor.titles') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('practitioners.view')
                        <li><a class="{{ Request::is('practitioners') ? 'active' : '' }}"  href="{{ route('practitioner.index') }}">{{ __('generic.list') }} {{ __('doctor.titles') }}</a></li>
                        @endcan
                        {{--}}@can('practitioners.create')
                        <li><a class="{{ Request::is('practitioners/create') ? 'active' : '' }}"   href="{{ route('practitioner.create') }}">{{ __('generic.create') }} {{ __('doctor.title') }}</a></li>
                        @endcan{{--}}
                    </ul>
                </li>
                @endcanany

                @canany(['patients.view','patients.create'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-user-injured"></i></span>
                        <span>{{ __('patient.titles') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('patients.view')
                        <li><a class="{{ Request::is('patients') ? 'active' : '' }}"  href="{{ route('patient.index') }}">{{ __('generic.list') }} {{ __('patient.titles') }}</a></li>
                        @endcan
                        @can('patients.create')
                        <li><a class="{{ Request::is('patients/create') ? 'active' : '' }}"   href="{{ route('patient.create') }}">{{ __('generic.create') }} {{ __('patient.title') }}</a></li>
                        @endcan
                        @if(auth()->user()->hasRole('admin'))
                            <li><a class="{{ Request::is('patients/create') ? 'active' : '' }}"   href="{{ route('patients.duplicates') }}">Combinar Duplicados</a></li>
                        @endif
                    </ul>
                </li>
                @endcanany
                @canany(['appointments.view','appointments.calendar','appointments.viewWaitlist'])
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side"><i class="fa fa-calendar-alt"></i></span>
                        <span>  {{ __('appointment.titles') }} </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('appointments.view')
                        <li><a class="{{ Request::is('appointments') ? 'active' : '' }}" href="{{ route('appointment.index') }}">{{ __('generic.list') }} {{ __('appointment.titles') }}</a></li>
                        @endif
                        @can('appointments.calendar')
                        <li><a class="{{ Request::is('appointments/calendar') ? 'active' : '' }}" href="{{ route('appointment.calendar') }}">{{ __('menu.calendar') }} </a></li>
                        @endif
                        @can('appointments.viewWaitlist')
                        <li><a class="{{ Request::is('appointments/waitlist') ? 'active' : '' }}" href="{{ route('appointment.waitlist') }}">{{ __('menu.waitlist') }} </a></li>
                        @endif
                    </ul>
                </li>
                @endcanany
                @can('consultations.view')
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side"> <i class="fa fa-stethoscope"></i></span>
                        <span>  {{ __('encounter.titles') }} </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('consultation') ? 'active' : '' }}" href="{{ route('consultation.index') }}">{{ __('generic.list') }} {{ __('encounter.titles') }}</a></li>
                    </ul>
                </li>
                @endcan
                @can('algorithms.view')
                <li class="menu-side">
                    <a class="{{ Request::is('medical-algorithms*') ? 'active' : '' }}" href="{{ route('algorithms.index') }}">
                        <span class="menu-side"><i class="fa fa-heartbeat"></i></span>
                        <span>{{ __('menu.algorithms') }}</span>
                    </a>
                </li>
                @endcan
                @canany(['service_request.view', 'medication_request.view'])
                    @if(!auth()->user()->practitioner || !auth()->user()->practitioner->is_medical_student)
                    <li class="submenu">
                        <a href="javascript:;">
                            <span class="menu-side"> <i class="fa fa-tasks"></i></span>
                            <span>  {{ __('menu.studies.repositories') }} </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: none;">
                            @can('service_request.view')
                            <li><a class="{{ Request::is('service_requests') ? 'active' : '' }}" href="{{ route('service_request.index') }}">{{ __('menu.studies.list') }}</a></li>
                            @endcan
                            @can('medication_request.view')
                            <li><a class="{{ Request::is('medication_requests') ? 'active' : '' }}" href="{{ route('medication_request.index') }}">Prescripciones</a></li>
                            @endcan
                        </ul>
                    </li>
                    @endif
                @endcanany
                @canany(['medicines.view','medicines.create'])
                    @if(!auth()->user()->practitioner || !auth()->user()->practitioner->is_medical_student)
                    <li class="submenu">
                        <a href="javascript:;">
                            <span class="menu-side">
                                <i class="fa fa-pills"></i></span>
                            <span> {{ __('menu.medicines.title') }} </span> <span class="menu-arrow"></span>
                        </a>
                        <ul style="display: none;">
                            @can('medicines.view')
                            <li><a class="{{ Request::is('medicines') ? 'active' : '' }}" href="{{route('medicine.index')}}">{{ __('generic.list') }} {{ __('menu.medicines.title') }}</a></li>
                            @endcan
                            {{--}}
                            @can('medicines.create')
                            <li><a class="{{ Request::is('medicines/create') ? 'active' : '' }}" href="{{route('medicine.create')}}">{{ __('generic.create') }} {{ __('menu.medicines.single') }}</a></li>
                            @endcan
                            {{--}}
                        </ul>
                    </li>
                    @endif
                @endcanany
                @canany(['inventory.view','inventory.create','inventory.manage_stock','inventory.view_reports'])
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side">
                            <i class="fa fa-boxes"></i></span>
                        <span> {{ __('menu.inventory.title') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('inventory.view')
                        <li><a class="{{ Request::is('inventory/items') ? 'active' : '' }}" href="{{ route('inventory.items.index') }}">{{ __('menu.inventory.catalog') }}</a></li>
                        @endcan
                        @can('inventory.create')
                        <li><a class="{{ Request::is('inventory/items/create') ? 'active' : '' }}" href="{{ route('inventory.items.create') }}">{{ __('menu.inventory.create_item') }}</a></li>
                        @endcan
                        @can('inventory.manage_stock')
                        <li><a class="{{ Request::is('inventory/stock') ? 'active' : '' }}" href="{{ route('inventory.stock.index') }}">{{ __('menu.inventory.stock_management') }}</a></li>
                        @endcan
                        @can('inventory.view_reports')
                        <li><a class="{{ Request::is('inventory/reports/low-stock') ? 'active' : '' }}" href="{{ route('inventory.reports.low-stock') }}">{{ __('menu.inventory.low_stock') }}</a></li>
                        <li><a class="{{ Request::is('inventory/reports/transactions') ? 'active' : '' }}" href="{{ route('inventory.reports.transactions') }}">{{ __('menu.inventory.transaction_history') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @canany(['surveys.view','surveys.create'])
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side">
                            <i class="fa fa-poll"></i></span>
                        <span> {{ __('menu.surveys.title') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('surveys.view')
                        <li><a class="{{ Request::is('surveys') ? 'active' : '' }}" href="{{ route('surveys.index') }}">{{ __('menu.surveys.list') }}</a></li>
                        @endcan
                        @can('surveys.create')
                        <li><a class="{{ Request::is('surveys/create') ? 'active' : '' }}" href="{{ route('surveys.create') }}">{{ __('menu.surveys.create') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @canany(['invoices.view','payments.view'])
                @if(!auth()->user()->practitioner || !auth()->user()->practitioner->is_medical_student)
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side">
                            <i class="fa fa-file-invoice-dollar"></i></span>
                        <span> {{ __('menu.accounts.title') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('invoices.view')
                        <li><a class="{{ Request::is('accounts/invoices') ? 'active' : '' }}" href="{{route('invoice.index')}}">{{ __('menu.accounts.invoices') }}</a></li>
                        @endcan
                        @can('payments.view')
                        <li><a class="{{ Request::is('accounts/payments') ? 'active' : '' }}" href="{{route('payment.index')}}">{{ __('menu.accounts.payments') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endif
                @endcanany
                @canany(['documents.view','documents.create'])
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side">
                            <i class="fa fa-file-pdf"></i></span>
                        <span> {{ __('Documentos') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('documents.view')
                        <li><a class="{{ Request::is('documents') ? 'active' : '' }}" href="{{route('documents.index')}}">{{ __('generic.list') }} {{__('Documentos')}}</a></li>
                        @endcan
                        @can('documents.create')
                        <li><a class="{{ Request::is('documents/create') ? 'active' : '' }}" href="{{route('documents.create')}}">{{ __('generic.create') }} {{__('Documento')}}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @canany(['settings.create_user_procedures','settings.create_consultation_template','settings.create_rapid_access','settings.create_working_hour_user','settings.invoice_template'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                            <i class="fa fa-cogs"></i></span>
                        <span> {{ __('menu.settings.title') }} </span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        @can('settings.create_user_procedures')
                            @if(!auth()->user()->practitioner || !auth()->user()->practitioner->is_medical_student)
                            <li><a class="{{ Request::is('settings/create_user_procedures') ? 'active' : '' }}"  href="{{ route('setting.create_user_procedures') }}">{{ __('menu.settings.services') }}</a></li>
                            @endif
                        @endcan
                        @can('settings.signature_and_seal')
                            @if(auth()->user()->practitioner && !auth()->user()->practitioner->is_medical_student)
                            <li><a class="{{ Request::is('settings/{id}/signature_and_seal') ? 'active' : '' }}"  href="{{ route('setting.signature_and_seal',auth()->user()->practitioner->id) }}">{{ __('menu.settings.signature_and_seal') }}</a></li>
                            @endif
                        @endcan
                        @can('settings.create_consultation_template')
                        <li><a class="{{ Request::is('settings/create_consultation_template') ? 'active' : '' }}"  href="{{ route('setting.create_template') }}">{{ __('menu.settings.consultation_template') }}</a></li>
                        @endcan
                        @can('settings.create_rapid_access')
                        <li><a class="{{ Request::is('settings/create_rapid_access') ? 'active' : '' }}"  href="{{ route('setting.create_rapid_access') }}">{{ __('menu.settings.rapid_access') }}</a></li>
                        @endcan
                        @can('settings.create_working_hour_user')
                        <li><a class="{{ Request::is('settings/create_working_hour_user') ? 'active' : '' }}"  href="{{ route('setting.create_working_hour_user') }}">{{ __('menu.settings.working_hours') }}</a></li>
                        @endcan
                        @if(auth()->user()->hasRole('doctor'))
                        <li><a class="{{ Request::is('settings/patient-categories') ? 'active' : '' }}"  href="{{ route('setting.patient_categories') }}">{{ __('Categorías de Pacientes') }}</a></li>
                        @endif
                        @if(auth()->user()->canPaySubscription())
                        @can('settings.prescription_template')
                            @if(!auth()->user()->practitioner || !auth()->user()->practitioner->is_medical_student)
                            <li><a class="{{ Request::is('settings/prescription-template') ? 'active' : '' }}"  href="{{ route('setting.prescription_template') }}">{{ __('menu.settings.prescription_template') }}</a></li>
                            @endif
                        @endcan
                        @can('settings.invoice_template')
                        <li><a class="{{ Request::is('settings/invoice-template') ? 'active' : '' }}"  href="{{ route('setting.invoice_template') }}">{{ __('menu.settings.invoice_template') }}</a></li>
                        <li><a class="{{ Request::is('settings/medical-leave-template') ? 'active' : '' }}"  href="{{ route('setting.medical_leave_template') }}">{{ __('menu.settings.medical_leave_template') }}</a></li>
                        @endcan
                        @if(auth()->user()->canPaySubscription())
                        <li><a class="{{ Request::is('settings/waitlist-settings') ? 'active' : '' }}"  href="{{ route('setting.waitlist_settings') }}">{{ __('Lista de Espera') }}</a></li>
                        <li><a class="{{ Request::is('settings/external-storage') ? 'active' : '' }}"  href="{{ route('setting.external_storage') }}">{{ __('Almacenamiento Externo') }}</a></li>
                        @endif
                        {{--}}
                        @if(auth()->user()->hasAnyRole(['admin','doctor']))
                            <li><a class="{{ Request::is('settings/zoom') ? 'active' : '' }}" href="{{ route('practitioner.settings.zoom') }}">{{ __('Mi Cuenta Zoom') }}</a></li>
                        @endif
                        {{--}}
                        @endif
                        @can('settings.signature_and_seal' && auth()->user()->practitioner)
                            @if(auth()->user()->practitioner && !auth()->user()->practitioner->is_medical_student)
                            <li><a class="{{ Request::is('settings/'.auth()->user()->practitioner->id.'/signature_and_seal') ? 'active' : '' }}"   href="{{ route('setting.signature_and_seal',auth()->user()->practitioner->id) }}">{{ __('doctor.signature-manager') }}</a></li>
                            @endif
                        @endcan
                        @if(auth()->user()->canPaySubscription())
                            <li><a class="{{ Request::is('client/referral_code/') ? 'active' : '' }}"   href="{{ route('client.referral_code') }}">{{ __('menu.settings.referral_code') }}</a></li>
                        @endif
                    </ul>
                </li>
                @endcanany

                @if(auth()->user()->can('patients.medical_history') && auth()->user()->patient)
                <li>
                    <a class="{{ Request::is('patients/'.auth()->user()->patient->id.'/medical_history') ? 'active' : '' }}"  href="{{ route('patient.medical_history',auth()->user()->patient->id) }}">
                        <span class="menu-side"><i class="fa fa-file-medical"></i></span>&nbsp;
                        <span>{{ __('patient.clinical_history') }}</span>
                    </a>
                </li>
                @endif
                @canany(['users.view', 'users.create','users.validate'])
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                            <i class="fa fa-users"></i></span>
                        <span> {{ __('menu.users.title') }} </span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        @can('users.view')
                        <li><a class="{{ Request::is('users') ? 'active' : '' }}"  href="{{ route('user.index') }}">{{ __('generic.list') }} {{ __('user.titles') }}</a></li>
                        @endcan
                        @can('users.create')
                            @if(auth()->user()->canPaySubscription())
                                <li><a class="{{ Request::is('users/create') ? 'active' : '' }}"  href="{{ route('user.create') }}">{{ __('generic.create') }} {{ __('user.title') }}</a></li>
                            @endif
                        @endcan
                        @can('users.validate')
                            <li><a class="{{ Request::is('users/pending-validations') ? 'active' : '' }}"  href="{{ route('user.pending-validations') }}">{{ __('menu.users.validate_documentation') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @role('admin')
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                            <i class="fa fa-key"></i></span>
                        <span> {{ __('menu.api.tokens') }} </span> <span class="menu-arrow"></span></a>
                    <ul style="display: none;">
                        <li><a class="{{ Request::is('api-tokens') ? 'active' : '' }}"  href="{{ route('api-tokens.index') }}">{{ __('menu.api.manage_tokens') }}</a></li>
                        <li><a class="{{ Request::is('api-tokens/create') ? 'active' : '' }}"  href="{{ route('api-tokens.create') }}">{{ __('menu.api.create_token') }}</a></li>
                    </ul>
                </li>
                @endrole
                @role('admin')
                <li class="menu-side">
                    <a href="{{ route('email.message-trace') }}" class="{{ Request::is('admin/email/message-trace*') ? 'active' : '' }}"><span class="menu-side">
                            <i class="fa fa-envelope"></i></span>
                        <span> Email Tracking </span>
                    </a>
                </li>
                @endrole
                @canany(['manage-roles', 'manage-permissions'])
                    <li class="submenu">
                        <a href="javascript:;"><span class="menu-side">
                            <i class="fa fa-shield-alt"></i></span>
                            <span> {{ __('menu.permissions.roles_and_permissions') }} </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;">
                            @can('manage-roles')
                                <li><a class="{{ Request::is('roles') ? 'active' : '' }}"  href="{{ route('role.index') }}">{{ __('menu.permissions.manage_roles') }}</a></li>
                            @endcan
                            @can('manage-permissions')
                                <li><a class="{{ Request::is('permissions') ? 'active' : '' }}"  href="{{ route('permission.index') }}">{{ __('menu.permissions.manage_permissions') }}</a></li>
                            @endcan
                        </ul>
                    </li>
                @endcanany

                @can('manage insurances')
                    <li class="menu-side">
                        <a class="{{ Request::is('insurances*') ? 'active' : '' }}" href="{{ route('insurances.index') }}">
                        <span class="menu-side">
                            <i class="fa fa-shield"></i>
                        </span>
                            <span>{{ __('menu.insurances.title') }}</span>
                        </a>
                    </li>
                @endcan
                @canany(['manage-packages'])
                    <li class="submenu">
                        <a href="javascript:;"><span class="menu-side">
                            <i class="fa fa-boxes-packing"></i></span>
                            <span> {{ __('menu.packages.title') }} </span> <span class="menu-arrow"></span></a>
                        <ul style="display: none;">
                                <li><a class="{{ Request::is('packages') ? 'active' : '' }}"  href="{{ route('package.index') }}">{{ __('generic.list') }} {{ __('package.titles') }}</a></li>
                                <li><a class="{{ Request::is('packages/create') ? 'active' : '' }}"  href="{{ route('package.create') }}">{{ __('generic.create') }} {{ __('package.title') }}</a></li>
                        </ul>
                    </li>
                @endcanany
                @if(auth()->user()->canPaySubscription() || auth()->user()->canany(['suscriptions.show', 'suscriptions.manage', 'suscriptions.invoices.index','suscriptions.payments.index', 'suscriptions.payments.settings']))
                <li class="submenu">
                    <a href="javascript:;"><span class="menu-side">
                        <i class="fa fa-dollar-sign"></i></span>
                        <span> @if(auth()->user()->hasAnyRole(['admin','contabilidad'])) {{ __('menu.subscriptions.title_plural') }} @else {{ __('menu.subscriptions.title_single') }} @endif</span>
                        <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @role('admin')
                            <li><a class="{{ Request::is('suscriptions/list') ? 'active' : '' }}"  href="{{ route('suscriptions.index') }}">{{ __('menu.subscriptions.list') }}</a></li>
                        @else
                            @can('suscriptions.show')
                                <li><a class="{{ Request::is('suscriptions') ? 'active' : '' }}"  href="{{ route('suscriptions.show') }}">{{ __('menu.subscriptions.view_plan') }}</a></li>
                            @endcan
                        @endrole
                        @can('suscriptions.invoices.index')
                            <li><a class="{{ Request::is('suscriptions/invoices') ? 'active' : '' }}"  href="{{ route('suscriptions.invoices.index') }}">{{ __('menu.accounts.invoices') }}</a></li>
                        @endcan
                        @can('suscriptions.payments.index')
                            <li><a class="{{ Request::is('suscriptions/payments') ? 'active' : '' }}"  href="{{ route('suscriptions.payments.index') }}">{{ __('menu.accounts.payments') }}</a></li>
                        @endcan
                        @can('suscriptions.payments.settings')
                            <li><a class="{{ Request::is('suscriptions/payments/settings') ? 'active' : '' }}"  href="{{ route('suscriptions.payments.settings') }}">{{ __('menu.subscriptions.payment_methods') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endif
                @canany(['quotations.view', 'service_types.view'])
                <li class="submenu">
                    <a href="javascript:;">
                        <span class="menu-side"><i class="fa fa-file-invoice-dollar"></i></span>
                        <span> {{ __('menu.quotations.title') }} </span> <span class="menu-arrow"></span>
                    </a>
                    <ul style="display: none;">
                        @can('quotations.view')
                        <li><a class="{{ Request::is('quotations') ? 'active' : '' }}"
                               href="{{ route('quotations.index') }}">{{ __('menu.quotations.list') }}</a></li>
                        @endcan
                        @can('service_types.view')
                        <li><a class="{{ Request::is('service-types') ? 'active' : '' }}"
                               href="{{ route('service-types.index') }}">{{ __('menu.quotations.service_types') }}</a></li>
                        @endcan
                    </ul>
                </li>
                @endcanany
                @canany(['reports.appointments.view','reports.invoices-payments.view'])
                <li class="submenu">
                    <a class="{{ Request::is('reports/*') ? 'active' : '' }}" href="#"><i class="fa fa-file-excel"></i> <span>{{ __('menu.reports.title') }}</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="{{ route('reports.index') }}">{{ __('menu.reports.view') }}</a></li>
                    </ul>
                </li>
                @endcanany
                @can('practitioners.directory')
                    <li>
                        <a class="{{ Request::is('practitioners/directory') ? 'active' : '' }}"  href="{{ route('practitioner.directory') }}">
                            <span class="menu-side"><i class="fa fa-user-md"></i></span>&nbsp;
                            <span>{{ __('patient.medical_directory') }}</span>
                        </a>
                    </li>
                @endcan
                @canany(['tickets.index'])
                <li>
                    <a class="{{ Request::is('tickets') ? 'active' : '' }}"  href="{{ route('tickets.index') }}">
                        <span class="menu-side"><i class="fa fa-ticket-alt"></i></span>&nbsp;
                        <span>{{ __('menu.support.title') }}</span>
                    </a>
                </li>
                @endcanany
                @if(auth()->user()->can('practitioners.profile') && auth()->user()->practitioner)
                <li>
                    <a class="{{ Request::is('practitioners/'.auth()->user()->practitioner->id.'/profile') ? 'active' : '' }}"  href="{{ route('practitioner.profile',auth()->user()->practitioner->id) }}">
                        <span class="menu-side"><i class="fa fa-cog"></i></span>&nbsp;
                        <span>{{ __('doctor.profile') }}</span>
                    </a>
                </li>
                @endif
                @if(auth()->user()->can('patients.profile') && auth()->user()->patient)
                    <li>
                        <a class="{{ Request::is('patients/'.auth()->user()->patient->id.'/profile') ? 'active' : '' }}"  href="{{ route('patient.profile',auth()->user()->patient->id) }}">
                            <span class="menu-side"><i class="fa fa-cog"></i></span>&nbsp;
                            <span>{{ __('patient.profile') }}</span>
                        </a>
                    </li>
                @endif
                @can('users.profile')
                    <li>
                        <a class="{{ Request::is('profile') ? 'active' : '' }}"  href="{{ route('profile.edit') }}">
                            <span class="menu-side"><i class="fa fa-cog"></i></span>&nbsp;
                            <span>{{ __('doctor.profile') }}</span>
                        </a>
                    </li>
                @endcan

            </ul>
            <div class="logout-btn">
                <a href="{{ url('logout') }}">
                    <span class="menu-side">
                        <i class="fa fa-sign-out-alt"></i></span>
                    <span>{{ __('menu.logout') }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
