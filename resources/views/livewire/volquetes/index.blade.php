<div>
    <h1 class="text-xl mb-6">VOLQUETES</h1> 

    <div class="">
        <flux:modal.trigger name="register-volquete">
            <flux:button variant="primary" color="indigo">
                Registrar Volquete
            </flux:button>
        </flux:modal.trigger>

        <flux:modal name="register-volquete" class="md:w-96">
            <div class="space-y-6">
                <div>
                    <flux:heading size="lg">
                        Registrar Volquete
                    </flux:heading>

                    <flux:text class="mt-2">
                        Ingrese los detalles del volquete.
                    </flux:text>
                </div>

                <flux:input
                    wire:model="placa"
                    label="Placa"
                    placeholder="Placa del Volquete"
                />

                <flux:input
                    wire:model="color"
                    label="Color"
                    placeholder="Color del Volquete"
                />

                <flux:input
                    wire:model="marca"
                    label="Marca"
                    placeholder="Marca del Volquete"
                />

                <flux:radio.group wire:model="estado" label="Estado">
                    <flux:radio value="1" label="Activo" checked />
                    <flux:radio value="2" label="Inactivo" />
                    <flux:radio value="3" label="En Reparación" />
                </flux:radio.group>

                <div class="flex justify-end">
                    <flux:button
                        wire:click="guardar"
                        variant="primary"
                    >
                        Guardar
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    </div>

    
    
    <div class="mt-5 mb-5">
        <flux:input
            wire:model.live="searchPlaca"
            placeholder="Buscar por placa..."
        /> 
    </div>

    <flux:card class="mt-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <flux:heading size="lg">
                    Volquetes
                </flux:heading>

                <flux:text>
                    Lista de volquetes registrados en el sistema.
                </flux:text>
            </div>

            <flux:badge color="blue">
                {{ $volquetes->count() }} registros
            </flux:badge>
        </div>

        <flux:separator class="mb-4" />

        <flux:table>
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>PLACA</flux:table.column>
                <flux:table.column>COLOR</flux:table.column>
                <flux:table.column>MARCA</flux:table.column>
                <flux:table.column>ESTADO</flux:table.column>
                <flux:table.column align="end">ACCIONES</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>

                @foreach($volquetes as $volquete)

                    <flux:table.row>

                        <flux:table.cell>
                            <flux:badge color="zinc">
                                #{{ $volquete->id }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            <strong>{{ $volquete->placa }}</strong>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $volquete->color ?: '-' }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $volquete->marca ?: '-' }}
                        </flux:table.cell>

                        <flux:table.cell>
                            @if($volquete->estado == 1)
                                <flux:badge color="green">
                                    Activo
                                </flux:badge>
                            @elseif($volquete->estado == 2)
                                <flux:badge color="yellow">
                                    Inactivo
                                </flux:badge>
                            @else
                                <flux:badge color="red">
                                    Reparación
                                </flux:badge>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="flex justify-end gap-2"> 

                                <flux:button
                                    size="sm"
                                    variant="ghost"
                                    icon="pencil-square"
                                />

                                <flux:modal.trigger name="delete-profile">
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="confirmarEliminacion({{ $volquete->id }})"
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
        {{ $volquetes->links() }}
    </div>

    {{-- MODAL PARA ELIMINAR --}}
    <flux:modal name="delete-profile" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">
                    Eliminar Volquete
                </flux:heading>

                <flux:text class="mt-2">
                    ¿Desea eliminar el volquete:
                    <strong>{{ $deletePlaca }}</strong>?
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
