<div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="crearGrupoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-3/6 max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <div class="modal-content p-6">
            <div class="modal-header flex justify-between items-center pb-4">
                <h5 class="modal-title text-xl font-semibold" id="exampleModalLongTitle">Nuevo grupo</h5>
                <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
                <span class="text-2xl">&times;</span>
                </button>
            </div>
            <form action="{{route('clientes.create')}}" method="POST">
                @csrf
                <div class="modal-body">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Nombre:</label>
                        <input type="search" name="nombreGrupo" value="{{old('nombreGrupo')}}" placeholder="Nombrar grupo..." class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent" autocomplete="off">
                    </div>             
                                
                    <div class="mb-4 relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Añadir Clientes:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchIntegrantesGrupo" placeholder="Buscar cliente..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                        </div>
                        <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchIntegrantesGrupo">
                            @foreach($todosclientes as $cliente)
                            @continue($cliente->estado == 0)
                            <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                <input type="checkbox" name="cliente[{{$cliente->id}}]" value="{{$cliente->id}}" class="mr-2">
                                <p class="text-black font-semibold  text-xs">{{$cliente->nombre}}</p>
                            </label>
                            @endforeach
                        </div>
                    </div> 
                    
                    <div class="mb-4 relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Añadir Etiquetas:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchEtiquetasGrupo" placeholder="Buscar etiqueta..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                        </div>
                        <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchEtiquetasGrupo">
                            @foreach($etiquetas as $etiqueta)
                            @continue($cliente->estado == 0)
                            <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                <input type="checkbox" name="etiqueta[{{$etiqueta->id}}]" value="{{$etiqueta->id}}" class="mr-2">
                                <p class="text-black font-semibold  text-xs">{{$etiqueta->nombre}}</p>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    
                </div>
                <div class="modal-footer flex justify-end gap-4">
                    <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" data-dismiss="modal" onclick="closeModal()">Cerrar</button>
                    <button type="submit" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" id="deleteButton">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>