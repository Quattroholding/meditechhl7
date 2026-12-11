<div>
    <div class="alert alert-info mb-4">
        <i class="fas fa-info-circle me-2"></i>
        Clasifica sus pacientes según el total facturado en la clínica en los últimos {{ $windowMonths }} meses.
        Las categorías de cada doctor son independientes; los rangos no pueden solaparse.
    </div>

    <div class="row">
        {{-- Formulario de categoría --}}
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="card-title mb-0">
                        <i class="fas fa-tags me-2"></i>
                        {{ $editingCategoryId ? 'Editar categoría' : 'Nueva categoría' }}
                    </div>
                </div>
                <div class="card-body">
                    <form wire:submit="saveCategory">
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" maxlength="100">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Gasto mínimo (USD)</label>
                                <input type="number" step="0.01" min="0" class="form-control @error('minAmount') is-invalid @enderror" wire:model="minAmount">
                                @error('minAmount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Gasto máximo (vacío = sin límite)</label>
                                <input type="number" step="0.01" min="0" class="form-control @error('maxAmount') is-invalid @enderror" wire:model="maxAmount">
                                @error('maxAmount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Beneficio asociado</label>
                            <textarea class="form-control @error('benefitDescription') is-invalid @enderror" rows="2" wire:model="benefitDescription"></textarea>
                            @error('benefitDescription') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row align-items-center mb-3">
                            <div class="col-6">
                                <label class="form-label">Color</label>
                                <input type="color" class="form-control form-control-color @error('color') is-invalid @enderror" wire:model="color">
                            </div>
                            <div class="col-6 pt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="category-active" wire:model="isActive">
                                    <label class="form-check-label" for="category-active">Activa</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> {{ $editingCategoryId ? 'Actualizar' : 'Guardar' }}
                            </button>
                            @if($editingCategoryId)
                                <button type="button" class="btn btn-light" wire:click="resetCategoryForm">Cancelar</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            {{-- Lista de categorías --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title mb-0">Mis categorías</div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" wire:click="recalculate" wire:loading.attr="disabled">
                        <i class="fas fa-sync me-1"></i> Recalcular ahora
                    </button>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($this->categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-start {{ $category->is_active ? '' : 'text-muted' }}">
                            <div>
                                <span class="badge me-1" style="background-color: {{ $category->color ?? '#6c757d' }}">&nbsp;</span>
                                <strong>{{ $category->name }}</strong>
                                @unless($category->is_active) <span class="badge bg-secondary ms-1">Inactiva</span> @endunless
                                <div class="small">
                                    ${{ number_format($category->min_amount, 2) }}
                                    – {{ $category->max_amount !== null ? '$'.number_format($category->max_amount, 2) : 'sin límite' }}
                                </div>
                                @if($category->benefit_description)
                                    <div class="small text-muted">{{ $category->benefit_description }}</div>
                                @endif
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-light" wire:click="editCategory({{ $category->id }})" title="Editar"><i class="fas fa-pen"></i></button>
                                <button type="button" class="btn btn-light text-danger"
                                    wire:click="deleteCategory({{ $category->id }})"
                                    wire:confirm="¿Eliminar esta categoría? Los pacientes quedarán sin categoría automática."
                                    title="Eliminar"><i class="fas fa-trash"></i></button>
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Aún no tiene categorías configuradas.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- Pacientes clasificados --}}
        <div class="col-lg-7">
            @if($manualPatientId)
                <div class="card border-warning mb-4">
                    <div class="card-header bg-light-warning">
                        <div class="card-title mb-0"><i class="fas fa-user-edit me-2"></i>Ajuste manual de categoría</div>
                    </div>
                    <div class="card-body">
                        <form wire:submit="saveManual">
                            <div class="mb-3">
                                <label class="form-label">Categoría</label>
                                <select class="form-select" wire:model="manualCategoryId">
                                    <option value="">Sin categoría</option>
                                    @foreach($this->categories->where('is_active', true) as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Motivo</label>
                                <input type="text" class="form-control @error('manualReason') is-invalid @enderror" wire:model="manualReason" maxlength="255">
                                @error('manualReason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning">Guardar ajuste</button>
                                <button type="button" class="btn btn-light" wire:click="closeManual">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title mb-0">Pacientes clasificados</div>
                    <input type="search" class="form-control form-control-sm w-auto" placeholder="Buscar nombre o ID..." wire:model.live.debounce.300ms="search">
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th class="text-end">Gasto ({{ $windowMonths }}m)</th>
                                <th>Categoría</th>
                                <th class="text-end"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($assignments as $assignment)
                                <tr>
                                    <td>
                                        {{ $assignment->patient?->name }}
                                        <div class="small text-muted">{{ $assignment->patient?->identifier }}</div>
                                    </td>
                                    <td class="text-end">${{ number_format($assignment->total_spent, 2) }}</td>
                                    <td>
                                        @if($assignment->category)
                                            <span class="badge" style="background-color: {{ $assignment->category->color ?? '#6c757d' }}">{{ $assignment->category->name }}</span>
                                        @else
                                            <span class="text-muted">Sin categoría</span>
                                        @endif
                                        @if($assignment->is_manual)
                                            <div class="small text-warning"><i class="fas fa-user-edit"></i> Manual: {{ $assignment->manual_reason }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-light" wire:click="openManual({{ $assignment->patient_id }})" title="Ajustar manualmente">
                                            <i class="fas fa-user-edit"></i>
                                        </button>
                                        @if($assignment->is_manual)
                                            <button type="button" class="btn btn-sm btn-light" wire:click="clearManual({{ $assignment->patient_id }})" title="Restaurar automática">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No hay pacientes clasificados todavía. Pulse "Recalcular ahora" después de crear categorías.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer">
                    @include('partials.pagination',['data'=>$assignments])
                </div>
            </div>
        </div>
    </div>
</div>
