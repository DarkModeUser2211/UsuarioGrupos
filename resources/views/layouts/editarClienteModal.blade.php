<div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="editarClienteModal{{$cliente->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-full max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <div class="modal-content p-6">
            <div class="modal-header flex justify-between items-center pb-4">
                <h5 class="modal-title text-xl font-semibold" id="exampleModalLabel">Editar cliente</h5>
                <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
                <span class="text-2xl">&times;</span>
                </button>
            </div>
            <form action="{{route('clientes.update',['id'=>$cliente->id, 'tipo'=>'cliente'])}}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-4 flex w-full gap-4">
                        <div class="form-group mb-4 w-3/6">
                            <label for="message-text" class="block text-sm font-medium text-gray-700">Nombre:</label>
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Renombrar cliente..." name="nombre" value="{{old('nombre', $cliente->nombre)}}">
                        </div>                
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Email:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar email..." name="email" value="{{old('email', $cliente->email)}}">
                        </div>
                    </div>       
                    <div class="form-group mb-4 flex w-full gap-4">
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Dirección:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar direccion..." name="direccion" value="{{old('direccion', $cliente->direccion)}}">
                        </div>
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Departamento:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar departamento..." name="departamento" value="{{old('departamento', $cliente->departamento)}}">
                        </div>
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Provincia:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar provincia..." name="provincia" value="{{old('provincia', $cliente->provincia)}}">
                        </div>
                    </div>
                    <div class="form-group mb-4 flex w-full gap-4">
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Distrito:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar distrito..." name="distrito" value="{{old('distrito', $cliente->distrito)}}">
                        </div>
                        <div class="form-group mb-4 w-full">
                            <label for="recipient-name" class="block text-sm font-medium text-gray-700">Telefono:</label> 
                            <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Cambiar telefono" name="numero" value="{{old('numero', $cliente->numero)}}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer flex justify-end gap-4">
                    <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" data-dismiss="modal" onclick="closeModal()">Cerrar</button>
                    <button type="submit" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" id="saveButton">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>