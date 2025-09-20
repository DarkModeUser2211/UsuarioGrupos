<x-app-layout>


    <!-- Modal 'agregar cliente' de la seccion de 'contacto' -->
    <div class="fixed inset-0 flex items-center justify-center z-50 opacity-0 pointer-events-none" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-overlay absolute inset-0 bg-gray-600 opacity-75 transition-opacity duration-500 ease-out" onclick="closeModal()"></div>
    <div class="modal-dialog relative w-full max-w-4xl mx-auto bg-white rounded-lg shadow-lg transform scale-95 opacity-0" role="document">
        <!-- Modal content de 'agregar cliente' de la seccion de 'contacto' -->
        <div class="modal-content p-6">
        <div class="modal-header flex justify-between items-center pb-4">
            <h5 class="modal-title text-xl font-semibold" id="exampleModalLabel">Nuevo cliente</h5>
            <button type="button" class="modal-x text-gray-500 hover:text-gray-700" aria-label="Close" onclick="closeModal()">
            <span class="text-2xl">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="formcliente">

            <div class="form-group mb-4 flex w-full gap-4">
                <div class="flex flex-col w-1/6">
                    <label for="tipoDocumento">Tipo Documento</label>
                    <select name="tipoDocumento" id="tipoDocumento" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="DNI">DNI</option>
                        <option value="RUC">RUC</option>
                        <option value="PASAPORTE">PASAPORTE</option>
                        <option value="CARNET EXTRANJERIA">CARNET EXTRANJERIA</option>
                    </select>
                </div>
                <div class="flex flex-col w-2/6">
                    <label for="numeroDocumento" class="block text-sm font-medium text-gray-700">Nro Documento:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="nroDocumento" name="nroDocumento">
                </div>
                <div class="form-group mb-4 w-3/6">
                    <label for="message-text" class="block text-sm font-medium text-gray-700">Nombre:</label>
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="nombreCliente" name="nombreCliente">
                </div>                

            </div>              
            <div class="form-group mb-4 flex w-full gap-4">
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Email:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="email" name="email">
                </div>
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Dirección:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="direccion" name="direccion">
                </div>
            </div> 

            <div class="form-group mb-4 flex w-full gap-4">
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Departamento:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="departamento" name="departamento">
                </div>
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Provincia:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="provincia" name="provincia">
                </div>
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Distrito:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="distrito" name="distrito">
                </div>
            </div>
            <div class="form-group mb-4 flex w-full gap-4">
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Telefono:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="telefono" name="telefono">
                </div>
                <div class="form-group mb-4 w-full">
                    <label for="recipient-name" class="block text-sm font-medium text-gray-700">Pagina Web:</label> 
                    <input type="text" class="form-control mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none 
                    focus:ring-2 focus:ring-blue-500 focus:border-transparent" id="paginaWeb" name="paginaWeb">
                </div>
            </div>            

            </form>
        </div>
        <div class="modal-footer flex justify-end gap-4">
            <button type="button" class="modal-close bg-gray-300 text-gray-800 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 
            px-4 py-2 rounded-md" data-dismiss="modal" onclick="closeModal()">Cerrar</button>
            <button type="button" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
            px-4 py-2 rounded-md" id="saveButton">Guardar</button>
        </div>
        </div>
    </div>
    </div> 



<div class="w-full h-full flex flex-col mt-2">

    <div class="border-b border-gray-300 flex gap-2 pb-2 mb-3 ml-6">
        <button id="botonSeccionClientes" class="px-2 text-black rounded-md hover:bg-gray-300 py-1" onclick="showSection(0)">Clientes</button>
        <button id="botonSeccionGrupos" class="px-2 text-black flex flex-row ml-2 rounded-md hover:bg-gray-300 py-1" onclick="showSection(1)"><div class="mr-1">Grupos</div><div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><path d="M1 20v-1a7 7 0 0 1 7-7v0a7 7 0 0 1 7 7v1"/><path d="M13 14v0a5 5 0 0 1 5-5v0a5 5 0 0 1 5 5v.5"/><path stroke-linejoin="round" d="M8 12a4 4 0 1 0 0-8a4 4 0 0 0 0 8m10-3a3 3 0 1 0 0-6a3 3 0 0 0 0 6"/></g></svg></div></button>
    </div>

    <!-- Contenedor de las secciones -->
    <div class="relative h-full ml-1">
        <!-- Sección 1 -->
        <div class="absolute w-full h-full transition-all duration-500 opacity-0" id="section1">
            <section class="w-full flex flex-col gap-2">
                <div class="w-full flex flex-col ">
                    <section class="flex justify-between w-full px-6 gap-6 overflow-auto">
                        <div class="gap-6 flex w-full justify-start">
                            <div class="flex flex-col ml-1">
                                <label for="selectFechas">Rango Fechas</label>
                                <select name="selectFechas" id="selectFechas">
                                    <option value="all">Todos</option>
                                    <option value="7"> 7 ultimos dias</option>
                                    <option value="30">30 dias</option>
                                    <option value="15">15 dias</option>
                                </select>
                            </div>


                            <div class="flex flex-col" >
                                <label for="desdeDate">Desde</label>
                                <input type="date" id="desdeDate" name="desdeDate">
                            </div>
                            
                            <div class="flex flex-col" >
                                <label for="hastaDate">hasta</label>                                
                                <input type="date" id="hastaDate" name="desdeDate">
                            </div>

                        </div>
                        <div class="flex w-full gap-6 justify-end">
                            <div class="relative w-full max-w-[400px]  flex justify-center items-center">
                                <svg class="absolute left-4" width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M19.728 17.2913L15.8332 13.3971C15.6574 13.2214 15.4191 13.1237 15.1691 13.1237H14.5323C15.6105 11.7449 16.2512 10.0107 16.2512 8.12421C16.2512 3.63636 12.6142 0 8.12559 0C3.63698 0 0 3.63636 0 8.12421C0 12.612 3.63698 16.2484 8.12559 16.2484C10.0125 16.2484 11.747 15.6079 13.126 14.5298V15.1665C13.126 15.4165 13.2236 15.6547 13.3994 15.8305L17.2942 19.7246C17.6614 20.0918 18.2552 20.0918 18.6185 19.7246L19.7241 18.6193C20.0913 18.2521 20.0913 17.6584 19.728 17.2913ZM8.12559 13.1237C5.36367 13.1237 3.12523 10.8896 3.12523 8.12421C3.12523 5.36276 5.35977 3.12469 8.12559 3.12469C10.8875 3.12469 13.126 5.35885 13.126 8.12421C13.126 10.8857 10.8914 13.1237 8.12559 13.1237Z" fill="#828B95"/>
                                </svg>
                                <input class="w-full border border-solid border-[#9F8E8E] h-9 inter font-normal text-base" style="padding-left:50px !important;"
                                type="text" placeholder="Buscar" autocomplete="off">
                            </div>
            
                            <button type="button" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 px-4  rounded-md text-sm" data-toggle="modal" 
                            data-target="exampleModal" data-whatever="@mdo">+ Nuevo</button>
                        </div>
                    </section>
                </div>  

                <table class="w-full h-full mt-2 flex flex-col  overflow-hidden">
                    <!-- HEADER -->
                    <thead class="bg-slate-200 w-full flex flex-col">
                        <tr class="w-full flex justify-around ">
                            <th class="w-1/12 flex items-center justify-center text-sm font-medium text-gray-500">
                                <input type="checkbox" id="all" class="w-5 h-5" >
                                <label for="all"></label>
                            </th>
                            <th class="w-3/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Nombre</p>
                            </th>
                            <th class="w-3/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Email</p>
                            </th>
                            <th class="w-1/12 flex items-center text-sm font-medium text-gray-500">
                                <p>N. Com.</p>
                            </th>
                            <th class="w-1/12 flex items-center text-sm font-medium text-gray-500">
                                <p>N. Dev.</p>
                            </th>
                            <th class="w-2/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Ultima Compra</p>
                            </th>                    
                            <th class="w-1/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Acciones</p>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-300 w-full flex flex-col">    
                        @foreach($clientes as $cliente)
                        
                        <tr class="w-full flex justify-around bg-slate-50 border-b border-gray-300">
                        <!-- CHECKBOX -->
                            <td class="w-1/12 flex items-center justify-center text-sm font-medium text-gray-500">
                                <input type="checkbox" id="all" class="w-5 h-5" > 
                                <label for="all"></label>
                            </td>
                        <!-- NOMBRE  -->
                            <td class="w-3/12 flex gap-2">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold  text-xs">{{ $cliente->nombre}}</p>
                                </section>
                            </td>
                        <!-- EMAIL -->
                            <td class="w-3/12 flex items-center gap-4 text-xs">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold  text-xs">{{ $cliente->email}}</p>
                                </section>
                            </td>
                        <!-- NRO COMPRAS -->
                            <td class="w-1/12 flex items-center gap-4 text-xs">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold  text-xs">{{ $cliente->numero_compras}}</p>
                                </section>
                            </td>
                        <!-- NRO DEVOLUCIONES -->
                            <td class="w-1/12 flex items-center gap-4 text-xs">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold  text-xs">{{ $cliente->numero_devoluciones}}</p>
                                </section>
                            </td>
                        <!-- ULTIMA COMPRA -->
                            <td class="w-2/12 flex items-center gap-4 text-xs">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold  text-xs">{{ str_replace('-', '/', $cliente->updated_at) }}</p>
                                </section>
                            </td>
                            
                        <!-- ACCIONES -->
                            <td id="acciones1263104" class="w-1/12 flex flex-row gap-2 items-center">
                                <a href="#{{ $cliente->id}}"  data-toggle="modal" data-target="editarClienteModal{{$cliente->id}}" title="ENVIAR POR CORREO" 
                                class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 
                                px-2 py-1 rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-3">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                    </svg>
                                </a>
                                <!-- MODAL 'EDITAR CLIENTE' DE LA SECCION DE 'CONTACTOS' -->
                                @include('layouts.editarClienteModal')
                                <a href="#{{ $cliente->id}}" 
                                class="bg-red-500 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-opacity-50 
                                px-2 py-1 rounded-md" data-toggle="modal" 
                                data-target="eliminarClienteModal{{ $cliente->id}}" title="NOTA DE DÉBITO">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </a>
                                <!-- MODAL 'ELIMINAR CLIENTE' DE LA SECCION DE 'CONTACTOS' -->
                                @include('layouts.eliminarClienteModal')
                            </td>
                        </tr>
                        @endforeach                        
                    </tbody>     
                    <tfoot class="w-full flex items-center justify-center h-14 pt-3 bg-white">
                        <tr>
                            <td>
                                {{ $clientes->links() }}
                            </td>
                        </tr>                        
                    </tfoot>   
                    
                    
                </table> 
                
            </section>
        </div>

        <!-- Sección 2 -->
        <div class="absolute w-full h-full transition-all duration-500 opacity-0 " id="section2">
            <section class="w-full flex flex-col gap-2">
                <!-- cabecera de la seccion grupo -->
                <div class="w-full flex flex-col">
                    <section class="flex justify-between w-full px-6 gap-6 overflow-auto">
                        <!-- flex a la izquierda -->
                        <div class="flex w-full justify-start pt-1">
                            <!-- barra de busqueda -->
                            <form class="w-full" method="GET">
                                <div class="relative w-full max-w-[400px]  flex justify-center items-center">
                                    <button class="bg-gray-300 text-white hover:bg-gray-500 focus:outline-none 
                                    focus:ring-2 focus:ring-gray-500 focus:ring-opacity-50 px-4  rounded-l-md text-sm py-2.5" type="submit">
                                        <svg class="left-4" width="16" height="16" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.728 17.2913L15.8332 13.3971C15.6574 13.2214 15.4191 13.1237 15.1691 13.1237H14.5323C15.6105 11.7449 16.2512 10.0107 16.2512 8.12421C16.2512 3.63636 12.6142 0 8.12559 0C3.63698 0 0 3.63636 0 8.12421C0 12.612 3.63698 16.2484 8.12559 16.2484C10.0125 16.2484 11.747 15.6079 13.126 14.5298V15.1665C13.126 15.4165 13.2236 15.6547 13.3994 15.8305L17.2942 19.7246C17.6614 20.0918 18.2552 20.0918 18.6185 19.7246L19.7241 18.6193C20.0913 18.2521 20.0913 17.6584 19.728 17.2913ZM8.12559 13.1237C5.36367 13.1237 3.12523 10.8896 3.12523 8.12421C3.12523 5.36276 5.35977 3.12469 8.12559 3.12469C10.8875 3.12469 13.126 5.35885 13.126 8.12421C13.126 10.8857 10.8914 13.1237 8.12559 13.1237Z" fill="#828B95"/>
                                        </svg>
                                    </button>
                                    <input class="w-full border border-solid border-[#9F8E8E] h-9 inter font-normal text-base" 
                                    type="search" placeholder="Buscar..." autocomplete="off" name="search">
                                </div>
                            </form>
                        </div>
                        <!-- flex a la derecha -->
                        <div class="flex w-full gap-6 justify-end">
                            <!-- boton para agregar etiquetas -->
                            <button type="button" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 px-4  rounded-md text-sm py-4" data-toggle="modal" 
                            data-target="crearEtiquetaModal" data-whatever="">+ Crear Etiqueta</button>
                            <!-- MODAL 'CREAR ETIQUETA' DE LA SECCION 'GRUPO' -->
                            @include('layouts.crearEtiquetaModal')
                            <!-- boton para crear grupos -->
                            <button type="button" class="bg-blue-500 text-white hover:bg-blue-700 focus:outline-none 
                            focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 px-4  rounded-md text-sm py-4" data-toggle="modal" 
                            data-target="crearGrupoModal" data-whatever="">+ Crear Grupo</button>
                            <!-- MODAL 'CREAR GRUPO' DE LA SECCION 'GRUPO' -->
                            @include('layouts.crearGrupoModal')
                        </div>
                    </section>
                </div>
                <!-- seccion de los grupos a mostrar con scroll -->
                <table class="w-full h-[28rem] flex flex-col">
                    <!-- HEADER -->
                    <thead class="bg-slate-200 w-full flex flex-col">
                        <tr class="w-full flex justify-around">
                            <th class="w-1/12 flex items-center justify-center text-sm font-medium text-gray-500">
                                <p>Icono</p>
                            </th>
                            <th class="w-2/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Nombre</p>
                            </th>
                            <th class="w-2/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Integrantes (3)</p>
                            </th>
                            <th class="w-1/12 flex items-center text-sm font-medium text-gray-500">
                                <p>F.creación</p>
                            </th>
                            <th class="w-1/12 flex items-center text-sm font-medium text-gray-500">
                                <p>Etiquetas (4)</p>
                            </th>                    
                            <th class="w-1/12 xl:w-2/12 flex items-center justify-start text-sm font-medium text-gray-500">
                                <p>Acciones</p>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-100 w-full flex flex-col overflow-auto border border-gray-300">
                        @foreach($grupos as $grupo)
                        
                        <tr class="options w-full min-h-[85px] flex justify-around bg-slate-50 border-b border-gray-300">
                        <!-- IMAGEN -->
                            <td class="w-1/12 flex items-center justify-center text-sm font-medium text-gray-500">
                                <div class="bg-gray-500 py-3 px-3 text-white rounded-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" d="M7 18v-1a5 5 0 0 1 5-5v0a5 5 0 0 1 5 5v1"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a3 3 0 1 0 0-6a3 3 0 0 0 0 6"/><circle cx="12" cy="12" r="10"/></g>
                                    </svg>
                                </div>
                            </td>
                        <!-- NOMBRE  -->
                            <td class="w-2/12 flex items-center">
                                <section class="max-h-full flex flex-col w-full text-sm overflow-auto">
                                    <p class="filterFromList text-black font-semibold text-xs">{{$grupo->nombre}}</p>
                                </section>
                            </td>
                        <!-- INTEGRANTES -->
                            <td class="w-2/12 flex items-center text-xs">
                                <section class="max-h-full flex flex-col w-full text-sm overflow-auto">
                                    {{-- contador --}}
                                    @php($i=0)
                                    @foreach($grupo->clientes as $cliente)
                                    {{-- MUESTRA SOLO LOS ELEMENTOS ACTIVOS --}}
                                    @continue($cliente->pivot->estado == 0)
                                    <p class="text-black font-semibold text-xs">{{$cliente->nombre}}.</p>
                                    @php($i++)
                                    @if($i >= 3)
                                        {{-- MUESTRA SOLO 3 ELEMENTOS --}}
                                        @break
                                    @endif
                                    @endforeach
                                </section>
                            </td>
                        <!-- FECHA DE CREACIÓN -->
                            <td class="w-1/12 flex items-center text-xs">
                                <section class="flex flex-col justify-center w-full text-sm">
                                    <p class="text-black font-semibold text-xs overflow-auto ml-2">{{ str_replace('-', '/', $grupo->created_at->format('d-m-Y')) }}</p>
                                </section>
                            </td>
                        <!-- ETIQUETAS -->
                            <td class="w-1/12 flex items-center text-xs">
                                <section class="max-h-full flex flex-col w-full text-sm overflow-auto">
                                    {{-- contador --}}
                                    @php($i=0)
                                    @foreach($grupo->etiquetas as $etiqueta)
                                    {{-- MUESTRA SOLO LOS ELEMENTOS ACTIVOS --}}
                                    @continue($etiqueta->pivot->estado == 0)
                                    <p class="text-black font-semibold text-xs">{{$etiqueta->nombre}}.</p>
                                    @php($i++)
                                    @if($i >= 4)
                                        {{-- MUESTRA SOLO 4 ELEMENTOS --}}
                                        @break
                                    @endif
                                    @endforeach
                                </section>
                            </td>
                            
                        <!-- ACCIONES -->
                            <td class="w-1/12 xl:w-2/12 flex flex-row pt-1 xl:pt-0 gap-2 items-center justify-start">
                                <div class="flex flex-col xl:flex-row pt-1 xl:pt-0 gap-2 items-center">
                                    <!-- boton para añadir cliente al grupo -->
                                    <button class="bg-green-500 py-1 px-2 text-white rounded-md" data-toggle="modal" 
                                    data-target="añadirClienteGrupoModal{{$grupo->id}}" title="EDITAR CLIENTES DEL GRUPO">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-edit-3 w-5 h-5 xl:w-6 xl:h-6" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 20v-1a7 7 0 0 1 7-7v0a7 7 0 0 1 7 7v1m-7-8a4 4 0 1 0 0-8a4 4 0 0 0 0 8"/></svg>
                                    </button>
                                    <!-- MODAL 'AÑADIR CLIENTE' DE LA SECCION 'GRUPO' -->
                                    @include('layouts.añadirClienteGrupoModal')
                                    <!-- boton para editar el grupo de manera general -->
                                    <button data-toggle="modal" 
                                    data-target="editarGrupoModal{{$grupo->id}}" title="EDITAR SIMPLE" 
                                    class="bg-blue-500 py-1 px-2 text-white rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-edit-3 w-5 h-5 xl:w-6 xl:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9"></path>
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                        </svg>
                                    </button>
                                    <!-- MODAL 'EDITAR GRUPO' DE LA SECCION 'GRUPO' -->
                                    @include('layouts.editarGrupoModal')
                                </div>
                                <div class="flex flex-col xl:flex-row pt-1 xl:pt-0 gap-2 items-center">
                                    <!-- boton para editar el grupo mas a detalle -->
                                    <button title="EDITAR COMPLEJO" 
                                    class="bg-blue-500 py-1 px-2 text-white rounded-md">
                                        <a href="{{route('clientes.edit',['id'=>$grupo->id])}}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-edit-3 w-5 h-5 xl:w-6 xl:h-6" viewBox="0 0 24 24">
                                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                                    <path d="M20 12V5.749a.6.6 0 0 0-.176-.425l-3.148-3.148A.6.6 0 0 0 16.252 2H4.6a.6.6 0 0 0-.6.6v18.8a.6.6 0 0 0 .6.6H11M8 10h8M8 6h4m-4 8h3m6.954 2.94l1-1a1.12 1.12 0 0 1 1.586 0v0a1.12 1.12 0 0 1 0 1.585l-1 1m-1.586-1.586l-2.991 2.991a1 1 0 0 0-.28.553l-.244 1.557l1.557-.243a1 1 0 0 0 .553-.28l2.99-2.992m-1.585-1.586l1.586 1.586"/>
                                                    <path d="M16 2v3.4a.6.6 0 0 0 .6.6H20"/>
                                                </g>
                                            </svg>
                                        </a>
                                    </button>
                                    <!-- boton para eliminar el grupo -->
                                    <button class="bg-red-500 py-1 px-2 text-white rounded-md" data-toggle="modal" 
                                    data-target="eliminarGrupoModal{{$grupo->id}}" title="ELIMINAR GRUPO">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="feather feather-edit-3 w-5 h-5 xl:w-6 xl:h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                    <!-- MODAL 'ELIMINAR GRUPO' DE LA SECCION 'GRUPO' -->
                                    @include('layouts.eliminarGrupoModal')
                                </div>
                            </td>
                        </tr>
                        @endforeach                        
                    </tbody>
                    <tfoot class="w-full flex items-center justify-center h-20 pt-2.5 bg-white">
                        <tr>
                            <td>
                                {{ $grupos->links() }}
                            </td>
                        </tr>                        
                    </tfoot>
                </table>
            </section>
        </div>
    </div>
</div>


<script>
    // Función para mostrar una sección u otra
    function showSection(sectionIndex) {
        // Ocultar ambas secciones
        document.getElementById('section1').classList.add('opacity-0');
        document.getElementById('section2').classList.add('opacity-0');

        // Mostrar la sección deseada
        if (sectionIndex === 0) {
            document.getElementById('botonSeccionClientes').classList.add('bg-gray-400');
            document.getElementById('botonSeccionGrupos').classList.remove('bg-gray-400');
            document.getElementById('section2').classList.add('pointer-events-none');
            document.getElementById('section1').classList.remove('opacity-0', 'pointer-events-none');
        } else {
            document.getElementById('botonSeccionGrupos').classList.add('bg-gray-400');
            document.getElementById('botonSeccionClientes').classList.remove('bg-gray-400');
            document.getElementById('section1').classList.add('pointer-events-none');
            document.getElementById('section2').classList.remove('opacity-0', 'pointer-events-none');
        }
    }

    

    // Mostrar la seccion que corresponda despues de hacer clic a un paginado o por default
    document.addEventListener('DOMContentLoaded', function() {
    // Obtenemos la URL actual
    const urlParams = new URLSearchParams(window.location.search);
    // Obtenemos los parametros
    const seccion = Array.from(urlParams.entries());
        if (seccion.length <= 0) {
            // Mostrar la primera sección por defecto
            showSection(0);
        }else{
            const lastArray = seccion[seccion.length - 1];
            const lastParam = lastArray[0];
            if (lastParam == 'clientes') {
            showSection(0);
            }else if (lastParam == 'grupos') {
                showSection(1);
            }else if (lastParam == 'search') {
                showSection(1);
            }
        }
    });

</script>

<!-- ABRIR MODAL INDEPENDIENTEMENTE DE QUE BOTON SE PRESIONE -->
<script>

    const botones = document.querySelectorAll('[data-toggle="modal"]');

    //iterar cada boton para que funcionen al hacer click
    botones.forEach(function(boton_id) {
        boton_id.addEventListener('click', function() {
            //obtener la informacion especifica del boton precionado
            const boton = this.getAttribute('data-target')
            //convertirla en un id con el cual obtener el modal
            const modal = document.getElementById(boton);

            // Lo mostramos
            modal.classList.remove('hidden');
            setTimeout(() => {
            modal.classList.remove('opacity-0', 'pointer-events-none'); // Lo hacemos visible
            modal.classList.add('opacity-100', 'transition-opacity', 'duration-500', 'ease-out'); // Aplicamos transición de opacidad
            modal.querySelector('.modal-dialog').classList.remove('scale-95', 'opacity-0'); // Restauramos la escala y opacidad
            modal.querySelector('.modal-dialog').classList.add('scale-100', 'opacity-100', 'transition-transform', 'transition-opacity', 'duration-500', 'ease-out'); // Animación de entrada
            }, 10); // Esto da tiempo para que el modal sea visible antes de que comience la animación

            function closeModal() {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modal.classList.remove('opacity-100','transition-opacity', 'duration-500', 'ease-out'); // Eliminamos las transiciones para no animar el cierre

                modal.querySelector('.modal-dialog').classList.add('scale-95', 'opacity-0');
                modal.querySelector('.modal-dialog').classList.remove('scale-100', 'opacity-100','transition-transform', 'transition-opacity', 'duration-500', 'ease-out');

                // Después de que la animación de cierre ha terminado, ocultamos el modal
                setTimeout(() => {
                modal.classList.add('hidden'); // Ocultamos completamente el modal sin animación
                }, 500); // Esto coincide con la duración de la transición de opacidad
            }

            // Cerrar el modal al hacer clic en la x, el boton close o el overlay
            modal.querySelector('.modal-x').addEventListener('click', closeModal);
            modal.querySelector('.modal-close').addEventListener('click', closeModal);
            modal.querySelector('.modal-overlay').addEventListener('click', closeModal);
        })
    })
    
    
</script>

<!-- Formulario del Modal del boton +Nuevo -->
<script>

document.getElementById('saveButton').addEventListener('click', function() {
        // Obtén los datos del formulario
        const tipoDocumento = document.getElementById('tipoDocumento').value;
        const nroDocumento = document.getElementById('nroDocumento').value;
        const nombreCliente = document.getElementById('nombreCliente').value;        
        const email = document.getElementById('email').value;
        const direccion = document.getElementById('direccion').value;
        const telefono = document.getElementById('telefono').value;
        const departamento = document.getElementById('departamento').value;
        const provincia = document.getElementById('provincia').value;
        const distrito = document.getElementById('distrito').value;

        // Verifica que ambos campos no estén vacíos
        if (nroDocumento && nombreCliente) {
            // Enviar los datos con Axios
            axios.post('./crearClientes', {
                tipoDocumento : tipoDocumento,
                nroDocumento : nroDocumento  ,
                nombreCliente : nombreCliente  ,
                email : email  ,
                direccion : direccion  ,
                telefono : telefono  ,
                departamento : departamento  ,
                provincia : provincia  ,
                distrito : distrito  ,
                
            })
            .then(response => {
                // Si la respuesta es exitosa
                alert('cliente guardado correctamente');
                location.reload()
                console.log(response.data);
                closeModal(); // Cerrar el modal
            })
            .catch(error => {
                // Si hay un error
                alert('Hubo un error al guardar el cliente');
                console.error(error);
            });
        } else {
            alert('Por favor, complete todos los campos');
        }
    });


  
</script>

<!-- FUNCION DE LOS CHECKBOXES CON DROP SELECT -->
<script>
    const dropchecks = document.querySelectorAll('[data-toggle="multiSelectToggle"]');

    //iterar cada boton para que funcionen al hacer click
    dropchecks.forEach(function(boton_id) {
        boton_id.addEventListener('click', function() {
            //obtener la informacion especifica del boton precionado
            const boton = this.getAttribute('data-target')
            //convertirla en un id con el cual obtener el modal
            const modal = document.getElementById(boton);

            // Lo mostramos
            modal.classList.toggle('hidden');
        })
    })
</script>
<!-- script del buscador que muestra informacion -->
<script>
    const buscadores = document.querySelectorAll('[data-toggle="multiSelectSearch"]');

    //iterar cada boton para que funcionen al hacer click
    buscadores.forEach(function(barra_id) {
        window.addEventListener("load",function () {
            barra_id.addEventListener('input', e=>{
                // IMPLEMENTAR AJAX DE SER NECESARIO AQUI
                // fetch(`/clientes`,{
                //     method:'post',
                //     body:JSON.stringify({texto : barra_id.value}),
                //     headers:{
                //         "Content-Type":"application/json",
                //         "X-Requested-With": "XMLHttpRequest",
                //         "X-CSRF-Token":document.head.querySelector("[name~=csrf-token][content]").content
                //     }
                // })
                // .then(response=>{
                //     return response.json()
                // })
                // .then(data=>{
                //     console.log(data)
                // })
                //
                const barra = barra_id.getAttribute('data-target')
                const fondo = document.getElementById(barra)
                fondo.querySelectorAll(".chkbox").forEach(chkbox =>{
                    if (e.target.value.length <= 0) {
                        chkbox.classList.add('hidden');
                        fondo.classList.add('hidden');
                    }else{
                        fondo.classList.remove('hidden');
                        chkbox.textContent.toLowerCase().includes(e.target.value.toLowerCase())
                            ?chkbox.classList.remove('hidden')
                            :chkbox.classList.add('hidden')
                    }
                })
            })
        })
    })
</script>
</x-app-layout>
