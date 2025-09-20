<div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="eliminarClienteModal{{ $cliente->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-5/12 max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <div class="modal-content p-6">
            <div class="modal-header flex justify-between items-center pb-4">
                <h5 class="modal-title text-xl font-semibold" id="exampleModalLongTitle">Eliminar cliente</h5>
                <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
                <span class="text-2xl">&times;</span>
                </button>
            </div>
            <div class="modal-body pb-7">
                <div class="pb-7">¿Seguro que quiere eliminar el cliente?</div>
                <div id="contenidoModal" class="text-gray-500 font-medium">{{ $cliente->nombre}}</div>
            </div>
            <div class="modal-footer flex justify-end gap-4">
                <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
                px-4 py-2 rounded-md" data-dismiss="modal" onclick="closeModal()">Cerrar</button>
                <form action="{{ route('clientes.update',['id'=>$cliente->id, 'tipo'=>'cliente'])}}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="estado" value="0">
                    <!-- <input type="text" name="estado" value="{{old('estado', $cliente->estado)}}"> -->
                    <button type="submit" class="bg-red-500 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>