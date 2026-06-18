<div>
    <h1 class="uppercase">{{ __('Control de Cargas') }}</h1>

    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8 mt-6">

        @foreach($volquetes as $volquete)

            <flux:card>
                <flux:heading size="lg">
                    {{ $volquete->placa }}
                </flux:heading>

                <flux:text class="mt-2 mb-4">
                    Marca: {{ $volquete->marca ?? 'No registrada' }} <br>
                    Color: {{ $volquete->color ?? 'No registrado' }}
                </flux:text>

                <flux:button
                    variant="danger"
                    wire:click="seleccionarVolquete({{ $volquete->id }})"
                >
                    Seleccionar
                </flux:button>
            </flux:card>

        @endforeach

    </div>

    {{-- TABLA CARGAS REALIZADAS POR FECHA --}}
    <flux:card class="mt-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <flux:heading size="lg">
                    Cargas
                </flux:heading>

                <flux:text>
                    Lista de cargas realizadas por fecha.
                </flux:text>
            </div>

            <flux:badge color="blue">
                {{ $cargas->count() }} registros
            </flux:badge>
        </div>

        <flux:separator class="mb-4" />

        <div class="flex flex-wrap gap-4 mb-4">

            {{-- Buscador --}}
            <div class="flex-1 min-w-[250px]">
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    icon="magnifying-glass"
                    placeholder="Buscar placa, material u observación..."
                />
            </div>

            {{-- Volquete --}}
            <div class="w-full md:w-64">
                <flux:select wire:model.live="filtroVolquete">

                    <option value="">
                        Todos los volquetes
                    </option>

                    @foreach($volquetes as $volquete)
                        <option value="{{ $volquete->id }}">
                            {{ $volquete->placa }}
                        </option>
                    @endforeach

                </flux:select>
            </div>

            {{-- Fecha Desde --}}
            <div>
                <flux:input
                    type="date"
                    wire:model.live="fechaInicio" 
                />
            </div>

            {{-- Fecha Hasta --}}
            <div>
                <flux:input
                    type="date"
                    wire:model.live="fechaFin" 
                />
            </div>

            {{-- Limpiar --}}
            <div class="flex items-end">
                <flux:button
                    variant="ghost"
                    icon="x-mark"
                    wire:click="limpiarFiltros"
                >
                    Limpiar
                </flux:button>
            </div>

            <a  target="_blank"
                href="{{ route('cargas.exportar', [
                    'search' => $search,
                    'volquete' => $filtroVolquete,
                    'fechaInicio' => $fechaInicio,
                    'fechaFin' => $fechaFin,
                ]) }}"
            >
                <flux:button icon="arrow-down-tray">
                    Exportar Excel
                </flux:button>
            </a>

        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>VOLQUETE</flux:table.column>
                <flux:table.column>MATERIAL</flux:table.column>
                <flux:table.column>OBSERVACIONES</flux:table.column>
                <flux:table.column>FECHA - HORA</flux:table.column>
                <flux:table.column align="end">ACCIONES</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>

                @foreach($cargas as $carga)

                    <flux:table.row>

                        <flux:table.cell>
                            <flux:badge color="zinc">
                                #{{ $carga->id }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            <strong>{{ $carga->volquete->placa ?? '-' }}</strong>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $carga->material ?: '-' }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $carga->observaciones ?: '-' }}
                        </flux:table.cell> 

                        <flux:table.cell>
                            {{ $carga->fecha_hora ?: '-' }}
                        </flux:table.cell> 

                        <flux:table.cell>
                            <div class="flex justify-end gap-2"> 

                                <flux:modal.trigger name="delete-profile">
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="confirmarEliminacion({{ $carga->id }})"
                                        icon="trash"
                                    />
                                </flux:modal.trigger>

                            </div>
                        </flux:table.cell>

                    </flux:table.row>

                @endforeach

            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">
        {{ $cargas->links() }}
    </div>



    {{-- MODAL PARA ELIMINAR --}}
    <flux:modal name="delete-profile" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    Eliminar Carga
                </flux:heading>

                <flux:text class="mt-2">
                    ¿Desea eliminar la carga:
                    <strong>{{ $deleteCarga }}</strong>?    
                </flux:text>
            </div>

            <div class="flex gap-2">
                <flux:spacer />

                <flux:modal.close>
                    <flux:button variant="ghost">
                        Cancelar
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    wire:click="eliminar"
                    variant="danger"
                >
                    Eliminar
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>