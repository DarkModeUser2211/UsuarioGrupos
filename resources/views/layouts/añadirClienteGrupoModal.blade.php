<div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="añadirClienteGrupoModal{{$grupo->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-3/6 max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <div class="modal-content p-6">
            <div class="modal-header flex justify-between items-center pb-4">
                <h5 class="modal-title text-xl font-semibold" id="exampleModalLongTitle">Añadir clientes al grupo</h5>
                <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
                <span class="text-2xl">&times;</span>
                </button>
            </div>
            <form action="{{route('clientes.update',['id'=>$grupo->id, 'tipo'=>'grupo'])}}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-4 flex w-full gap-4">
                        <div class="form-group mb-4 w-full">
                            <div class="relative">
                                <div class="">
                                    <div class="flex mb-1 gap-0.5 flex-wrap">
                                        
                                    </div>
                                    <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchOptionsIntegrantes{{$grupo->id}}" placeholder="Añadir cliente..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                                </div>
                                <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchOptionsIntegrantes{{$grupo->id}}">
                                    @foreach($todosclientes as $cliente)
                                    @continue(in_array($cliente->nombre, $grupo->clientes()->wherePivot('estado',true)->pluck('nombre')->toArray()))
                                    <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                        <input type="checkbox" name="cliente[{{$cliente->id}}]" value="{{$cliente->id}}" class="mr-2">
                                        <p class="text-black font-semibold  text-xs">{{$cliente->nombre}}</p>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-header flex justify-between items-center pb-4">
                    <h5 class="modal-title text-xl font-semibold" id="exampleModalLongTitle">Eliminar clientes del grupo</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-4 flex w-full gap-4">
                        <div class="form-group mb-4 w-full">
                            <div class="relative">
                                <div class="">
                                    <div class="flex mb-1 gap-0.5 flex-wrap">
                                        @foreach($grupo->clientes as $cliente)
                                        @continue($cliente->pivot->estado == 0)
                                        <button type="button" class="border border-gray-400 rounded-md p-1 text-xs font-medium flex flex-row items-center">{{old('cliente', $cliente->nombre)}}
                                        {{-- <span class="text-sm font-extrabold text-gray-500">&times;</span></button> --}}
                                        @endforeach
                                    </div>
                                    <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchOptionsEliIntegrantes{{$grupo->id}}" placeholder="Eliminar cliente..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                                </div>
                                <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchOptionsEliIntegrantes{{$grupo->id}}">
                                    @foreach($grupo->clientes as $cliente)
                                    @continue($cliente->pivot->estado == 0)
                                    <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                        <input type="checkbox" name="cliente[{{$cliente->id}}]" value="{{$cliente->id}}" {{ in_array($cliente->nombre, $grupo->clientes->pluck('nombre')->toArray()) ? 'checked' : ''}} class="mr-2">
                                        <p class="text-black font-semibold  text-xs">{{$cliente->nombre}}</p>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex justify-end gap-4">
                    <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" data-dismiss="modal" onclick="closeModal()">Cerrar</button>
                    <button type="submit" name="grupoIndex" value="{{$grupo->id}}" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" id="saveButton">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>