<x-app-layout>
    <div class="modal-content p-6">
        <div class="modal-header flex justify-between items-center pb-4 -mt-3">
            <h5 class="modal-title text-xl font-semibold" id="exampleModalLabel">Editar Grupo</h5>
        </div>
        <form action="{{route('clientes.update',['id'=>$grupo->id, 'tipo'=>'grupo'])}}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex">
                <div class="form-group mb-4 flex flex-col w-full gap-0.5">
                    <div class="form-group mb-2 w-3/6">
                        <label for="message-text" class="block text-sm font-medium text-gray-700">Nombre del grupo:</label>
                        <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                        focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Renombrar grupo..." name="nombre" value="{{old('nombre', $grupo->nombre)}}">
                    </div>
                    <div class="relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Añadir Clientes:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchOptionsIntegrantes{{$grupo->id}}" placeholder="Buscar cliente..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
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
                    <div class="relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Eliminar Clientes:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                @foreach($grupo->clientes as $cliente)
                                @continue($cliente->pivot->estado == 0)
                                <button type="button" class="border border-gray-400 rounded-md p-1 text-xs font-medium flex flex-row items-center">{{old('cliente', $cliente->nombre)}}
                                {{-- <span class="text-sm font-extrabold text-gray-500">&times;</span></button> --}}
                                @endforeach
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchOptionsEliIntegrantes{{$grupo->id}}" placeholder="Buscar cliente..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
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
                    <div class="mb-4 relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Añadir Etiquetas:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchAddIntegrantes{{$grupo->id}}" placeholder="Buscar etiqueta..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                        </div>
                        <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchAddIntegrantes{{$grupo->id}}">
                            @foreach($etiquetas as $etiqueta)
                            @continue(in_array($etiqueta->nombre, $grupo->etiquetas()->wherePivot('estado',true)->pluck('nombre')->toArray()))
                            <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                <input type="checkbox" name="etiqueta[{{$etiqueta->id}}]" value="{{$etiqueta->id}}" class="mr-2">
                                <p class="text-black font-semibold  text-xs">{{$etiqueta->nombre}}</p>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-4 relative">
                        <label for="recipient-name" class="block text-sm font-medium text-gray-700">Eliminar Etiquetas:</label>
                        <div class="">
                            <div class="flex mb-1 gap-0.5 flex-wrap">
                                @foreach($grupo->etiquetas as $etiqueta)
                                @continue($etiqueta->pivot->estado == 0)
                                <button type="button" class="border border-gray-400 rounded-md p-1 text-xs font-medium flex flex-row items-center">{{old('etiquetas', $etiqueta->nombre)}}
                                {{-- <span class="text-sm font-extrabold text-gray-500">&times;</span></button> --}}
                                @endforeach
                            </div>
                            <input type="search" data-toggle="multiSelectSearch" data-target="multiSelectSearchEditIntegrantes{{$grupo->id}}" placeholder="Buscar etiqueta..." class="bg-white border border-gray-300 rounded p-2 w-full text-left flex items-center justify-between">
                        </div>
                        <div class="hidden absolute bg-white border rounded shadow-md w-full z-10 max-h-32 overflow-auto" id="multiSelectSearchEditIntegrantes{{$grupo->id}}">
                            @foreach($grupo->etiquetas as $etiqueta)
                            @continue($etiqueta->pivot->estado == 0)
                            <label class="chkbox flex items-center p-2 hover:bg-gray-100 cursor-pointer">
                                <input type="checkbox" name="etiqueta[{{$etiqueta->id}}]" value="{{$etiqueta->id}}" {{ in_array($etiqueta->nombre, $grupo->etiquetas->pluck('nombre')->toArray()) ? 'checked' : ''}} class="mr-2">
                                <p class="text-black font-semibold  text-xs">{{$etiqueta->nombre}}</p>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer flex justify-end gap-4">
                <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
                px-4 py-2 rounded-md" data-dismiss="modal">Cerrar</button>
                <button type="submit" name="grupoIndex" value="{{$grupo->id}}" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
                    px-4 py-2 rounded-md" id="saveButton">Guardar</button>
            </div>
        </form>
    </div>
    <script>
        const buscadores = document.querySelectorAll('[data-toggle="multiSelectSearch"]');

        //iterar cada boton para que funcionen al hacer click
        buscadores.forEach(function(barra_id) {
            barra_id.addEventListener('input', e=>{
                const barra = barra_id.getAttribute('data-target')
                const fondo = document.getElementById(barra)
                fondo.querySelectorAll(".chkbox").forEach(chkbox =>{
                    if (e.target.value.length > 0) {
                        fondo.classList.remove('hidden');
                        chkbox.textContent.toLowerCase().includes(e.target.value.toLowerCase())
                            ?chkbox.classList.remove('hidden')
                            :chkbox.classList.add('hidden')
                    }else{
                        chkbox.classList.add('hidden');
                        fondo.classList.add('hidden');
                    }
                })
            })
        })
    </script>
</x-app-layout>