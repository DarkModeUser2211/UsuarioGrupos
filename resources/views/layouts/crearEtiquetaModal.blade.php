<div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="crearEtiquetaModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-2/6 max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <div class="modal-content p-6">
            <div class="modal-header flex justify-between items-center pb-4">
                <h5 class="modal-title text-xl font-semibold" id="exampleModalLongTitle">Crear una nueva etiqueta</h5>
                <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
                <span class="text-2xl">&times;</span>
                </button>
            </div>
            <form action="{{route('clientes.create')}}" method="POST">
                @csrf
                <div class="modal-body mb-4">
                    <label for="message-text" class="block text-sm font-medium text-gray-700">Nombre:</label>
                    <input type="search" name="nombreEtiqueta" value="{{old('nombreEtiqueta')}}" placeholder="Nombrar etiqueta..." class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" autocomplete="off">
                </div>
                <div class="modal-body mb-4">
                    <label for="message-text" class="block text-sm font-medium text-gray-700">Codigo:</label>
                    <input type="search" name="codigo" value="{{old('codigo')}}" placeholder="Codigo de la etiqueta..." class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" autocomplete="off">
                </div>
                <div class="modal-body mb-4">
                    <label for="message-text" class="block text-sm font-medium text-gray-700">Empresa_id:</label>
                    <input type="search" name="empresas_id" value="{{old('empresas_id')}}" placeholder="Empresa_id de la etiqueta..." class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" autocomplete="off">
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