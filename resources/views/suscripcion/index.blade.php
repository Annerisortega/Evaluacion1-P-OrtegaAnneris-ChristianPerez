<x-layout>
<div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Tarjeta blanca contenedora --}}

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">

                    {{-- Tabla --}}

                    <div class="overflow-x-auto relative">

                        <table class="w-full text-sm text-left text-gray-500">

                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">

                                <tr>

                                    <th scope="col" class="py-3 px-6">Plan</th>

                                    <th scope="col" class="py-3 px-6">Costo</th>

                                    <th scope="col" class="py-3 px-6">Duración</th>

                                    <th scope="col" class="py-3 px-6">Vencimiento</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse ($suscripciones as $suscripcion)

                                    <tr class="bg-white border-b hover:bg-gray-50">

                                        <td class="py-4 px-6 font-medium text-gray-900">

                                            {{ $suscripcion->Plan }}

                                        </td>

                                        <td class="py-4 px-6">

                                            ${{ number_format($suscripcion->CostoMensual, 2) }}

                                        </td>

                                        <td class="py-4 px-6">

                                            {{ $suscripcion->MaximoDias }} días

                                        </td>

                                        <td class="py-4 px-6">

                                            {{ optional($suscripcion->Vencimiento)->format('d/m/Y') ?? 'N/A' }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="5" class="py-8 px-6 text-center text-gray-400">

                                            <div class="flex flex-col items-center justify-center">

                                                <p>No hay suscripciones registradas aún.</p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>



                    {{-- Paginación --}}

                    <div class="mt-4">

                        {{ $suscripciones->links() }}

                    </div>

                    

                </div>

            </div>

        </div>

    </div>
    </x-layout>