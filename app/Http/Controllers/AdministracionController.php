<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Cliente;
use App\Models\Etiqueta;
use App\Models\Grupo;
use App\Models\Marketplace;
use App\Models\Medida;
use App\Models\Categoria;
use App\Models\ClienteGrupo;
use App\Models\EtiquetaGrupo;
use App\Models\Linea;
use App\Models\Permission;
use App\Models\User;
use App\Models\Marca;

use Carbon\Carbon;



class AdministracionController extends Controller
{
    // MARKETPLACES 
        public function marketplaces(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $marketplaces = Marketplace::where('empresas_id', $empresas_id)
                            ->orderBy('id', 'desc')  // Ordenar por id de mayor a menor
                            ->paginate(10);

            // Retornar la vista con las tiendas y productos
            return view('marketplaces',compact('marketplaces'));
        }
        public function crearMarketplaces(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la imagen. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Marketplace::where('nombre', $request->input('nombreMarketplace'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $marketplace = new Marketplace();
            $marketplace->codigo = $request->input('codigoMarketplace');
            $marketplace->nombre = $request->input('nombreMarketplace');
            $marketplace->empresas_id = $user->empresas_id ;
            $marketplace->save();
            // 'Producto registrado exitosamente'
            return response()->json(['message' => $marketplace], 201);
        }
        public function editarMarketplaces(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede editar el marketplace. Usuario no autenticado o sin empresa asignada.'], 403);
            }
            $idMarketplace = $request->input('idMarketplace');
            // Buscar el marketplace por ID
            $marketplace = Marketplace::find($idMarketplace);
            $marketplaceCodigo = Marketplace::where('codigo', $request->input('codigoMarketplace'))->first();
            
            // Verificar si el marketplace existe
            if (!$marketplace) {
                return response()->json(['message' => 'Marketplace no encontrado.'], 404);
            }
            if ($marketplaceCodigo) {
                return response()->json(['message' => 'El codigo ya Existe'], 200);
            }
        
            // Verificar si el marketplace pertenece a la empresa del usuario
            if ($marketplace->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para editar este marketplace.'], 403);
            }
        
            // Actualizar el nombre del marketplace
            $marketplace->codigo = $request->input('codigoMarketplace');
            $marketplace->nombre = $request->input('nombreMarketplace');
            $marketplace->save();
        
            return response()->json(['message' => 'Marketplace actualizado exitosamente', 'marketplace' => $marketplace], 200);
        }
        
        public function eliminarMarketplaces(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede eliminar el marketplace. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            // Buscar el marketplace por ID
            $marketplace = Marketplace::find($request->input('idMarketplace'));
        
            // Verificar si el marketplace existe
            if (!$marketplace) {
                return response()->json(['message' => 'Marketplace no encontrado.'], 200);
            }
        
            // Verificar si el marketplace pertenece a la empresa del usuario
            if ($marketplace->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para eliminar este marketplace.'], 200);
            }
        
            // Eliminar el marketplace
            $marketplace->delete();
        
            return response()->json(['message' => 'Marketplace eliminado exitosamente.'], 200);
        }
                
    // CLIENTES 
        public function clientes(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = 1;
            // Segundo where para filtrar los de estado inactivo
            $clientes = Cliente::where('empresas_id', $empresas_id)->where('estado', '!=', false)->paginate(10, ['*'], 'clientes');
            // Todos los clientes
            $todosclientes = Cliente::where('estado', '!=', false)->get();
            // Obtener etiquetas
            $etiquetas = Etiqueta::where('estado', '!=', false)->get();
            // Obtener grupos
            $grupos = Grupo::query()
                ->where('estado', '!=', false)
                ->when(request('search'),function($query){
                    return $query->where('nombre','like', '%'.request('search').'%');
                    // ->orWhereHas('clientes',function($q){
                    //     $q->where('nombre','like','%'.request('search').'%');
                    // })
                    // ->orWhereHas('etiquetas',function($q){
                    //     $q->where('nombre','like','%'.request('search').'%');
                    // });
                })
                ->paginate(4, ['*'], 'grupos')
                ->withQueryString();

            // Retornar la vista con las tiendas y productos
            return view('clientes',compact('clientes','todosclientes','etiquetas','grupos'));
        }
        public function crearClientes(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Cliente::where('nro_documento', $request->input('numeroDocumento'))->first();

            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El Cliente ya existe'], 400);
            }

            // Crear el nuevo producto
            $cliente = new Cliente();
            $cliente->tipo_documento = $request->input('tipoDocumento');
            $cliente->nro_documento = $request->input('nroDocumento');
            $cliente->nombre = $request->input('nombreCliente');

            $cliente->email = $request->input('email');
            $cliente->numero = $request->input('telefono');
            $cliente->direccion = $request->input('direccion');
            $cliente->departamento = $request->input('departamento');
            $cliente->provincia = $request->input('provincia');
            $cliente->distrito = $request->input('distrito');
            
            $cliente->empresas_id = $user->empresas_id ;



            $cliente->save();

            // 'Producto registrado exitosamente'
            return response()->json(['message' => $cliente], 201);



        }
        public function updateClientes(Request $request, $id, $tipo){
            // Obtener el usuario autenticado

            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            // if (!$user || !$user->empresas_id) {
            //     return response()->json(['message' => 'No se puede registrar. Usuario no autenticado o sin empresa asignada.'], 403);
            // }

            // debido a que todo es en una sola pagina, separar la clase de consulta por tipos
            if ($tipo=='cliente') {
                $validatedData = $request->validate([
                    'nombre' => 'sometimes|required|string|max:180',
                    // 'email' => ['sometimes', 'required', 'email', Rule::unique('clientes','email')->ignore($cliente->id)],
                    'email' => 'sometimes|required|email',
                    'direccion' => 'sometimes|required|string|max:255',
                    'departamento' => 'sometimes|required|string|max:150',
                    'provincia' => 'sometimes|required|string|max:150',
                    'distrito' => 'sometimes|required|string|max:150',
                    // 'numero' => ['sometimes', 'required', 'digits_between:9,15', Rule::unique('clientes','numero')->ignore($cliente->id)],
                    'numero' => 'sometimes|required|digits_between:9,15',
                    'estado' => 'sometimes|required|boolean',
                ]);
                // Actualizar cliente
                $cliente = Cliente::find($id);
                $cliente->update($validatedData);

            }elseif ($tipo=='grupo') {
                $validatedData = $request->validate([
                    'nombre' => 'sometimes|required|string|max:180',
                    // 'email' => ['sometimes', 'required', 'email', Rule::unique('clientes','email')->ignore($cliente->id)],
                    'email' => 'sometimes|required|email',
                    'direccion' => 'sometimes|required|string|max:255',
                    'departamento' => 'sometimes|required|string|max:150',
                    'provincia' => 'sometimes|required|string|max:150',
                    'distrito' => 'sometimes|required|string|max:150',
                    // 'numero' => ['sometimes', 'required', 'digits_between:9,15', Rule::unique('clientes','numero')->ignore($cliente->id)],
                    'numero' => 'sometimes|required|digits_between:9,15',
                    'estado' => 'sometimes|required|boolean',
                ]);
                // Actualizar grupo
                $grupo = Grupo::find($id);
                $grupo->update($validatedData);
                //EDITARGRUPOMODAL SELECCIONES
                $opcionesSeleccionadas = $request->input('etiqueta', []);
                if ($opcionesSeleccionadas != null) {
                    //verificar si ya existen las relaciones en la tabla pivote
                    $grupoIndex = $request->input('grupoIndex');
                    $idsElementos = EtiquetaGrupo::where('grupo_id', $grupoIndex)->get();
                    if (sizeof($idsElementos) != 0) {
                        foreach ($idsElementos as $ids) {
                            $pivoteEtiqueta = EtiquetaGrupo::where('etiqueta_id', $ids->etiqueta_id)->where('grupo_id', $grupoIndex)->first();
                            if (isset($opcionesSeleccionadas[$ids->etiqueta_id])) {
                                $pivoteEtiqueta->estado = true;
                            } else {
                                $pivoteEtiqueta->estado = false;
                            }
                            $pivoteEtiqueta->save();
                        }
                    }
                    //obtener las etiquetas actuales del grupo que esten activas
                    $etiquetaExiste = EtiquetaGrupo::where('grupo_id', $grupoIndex)->where('estado',true)->pluck('etiqueta_id')->toArray();
                    //crear nuevas relaciones si no existen en la tabla EtiquetaGrupo
                    foreach ($opcionesSeleccionadas as $elemento) {
                        //continua si existe y esta activo
                        if (!in_array($elemento, $etiquetaExiste)) {
                            $etiqueta = new EtiquetaGrupo();
                            $etiqueta->etiqueta_id = $opcionesSeleccionadas[$elemento];
                            $etiqueta->grupo_id = $grupoIndex;
                            $etiqueta->save();
                        }
                    }
                }
                //AÑADIRCLIENTESGRUPOMODAL SELECCIONES
                $clientesSeleccionados = $request->input('cliente', []);
                if ($clientesSeleccionados != null) {
                    //verificar si ya existen las relaciones en la tabla pivote
                    $grupoIndex = $request->input('grupoIndex');
                    $idsClientes = ClienteGrupo::where('grupo_id', $grupoIndex)->get();
                    if (sizeof($idsClientes) != 0) {
                        foreach ($idsClientes as $ids) {
                            $pivoteCliente = ClienteGrupo::where('cliente_id', $ids->cliente_id)->where('grupo_id', $grupoIndex)->first();
                            if (isset($clientesSeleccionados[$ids->cliente_id])) {
                                $pivoteCliente->estado = true;
                            } else {
                                $pivoteCliente->estado = false;
                            }
                            $pivoteCliente->save();
                        }
                    }
                    //obtener los clientes actuales del grupo que esten activos
                    $clienteExiste = ClienteGrupo::where('grupo_id', $grupoIndex)->where('estado',true)->pluck('cliente_id')->toArray();
                    //crear nuevas relaciones si no existen en la tabla ClienteGrupo
                    foreach ($clientesSeleccionados as $elemento) {
                        //continua si existe y esta activo
                        if (!in_array($elemento, $clienteExiste)) {
                            $cliente = new ClienteGrupo();
                            $cliente->cliente_id = $clientesSeleccionados[$elemento];
                            $cliente->grupo_id = $grupoIndex;
                            $cliente->save();
                        }
                    }
                }
            }
            return redirect()->route('clientes');

        }
        public function editarClientes(Request $request){
            $grupo = Grupo::findOrFail($request->id);
            $todosclientes = Cliente::where('estado', '!=', false)->get();
            $etiquetas = Etiqueta::where('estado', '!=', false)->get();
            return view('editarGrupoPagina', compact('grupo','todosclientes','etiquetas'));
        }
        //CREAR ETIQUETAS O GRUPOS
        public function createClientes(Request $request){
            // MOSTRAR ETIQUETAS E INTEGRANTES SELECCIONADOS PARA LOS GRUPOS
            // $response= [
            //     "success"=>false,
            //     "message"=>"Hubo un error"
            // ];
            // if ($request->ajax()) {
            //     $response= [
            //         "success"=>true,
            //         "message"=>"Existe Json"
            //     ];
            //     return response()->json($response);
            // }
            // VALIDAR DATOS DE LA ETIQUETA
            $validatedData = $request->validate([
                'nombreEtiqueta' => 'sometimes|required|string|max:180',
                'codigo' => 'sometimes|required|string|max:180',
                'empresas_id' => 'sometimes|required|numeric|min:0',
            ]);
            // CREAR ETIQUETA MODAL
            if ($validatedData != null) {
                $etiqueta = new Etiqueta();
                $etiqueta->nombre = $validatedData['nombreEtiqueta'];
                $etiqueta->codigo = $validatedData['codigo'];
                $etiqueta->empresas_id = $validatedData['empresas_id'];
                $etiqueta->save();
            }
            // CREAR GRUPO MODAL
            //clientes selecciones
            $clientesSeleccionados = $request->input('cliente', []);
            //etiquetas selecciones
            $opcionesSeleccionadas = $request->input('etiqueta', []);
            //ejecutar si no hay campos vacios
            if (($request->input('nombreGrupo') != null) &&($clientesSeleccionados != null) && ($opcionesSeleccionadas != null)) {
                $grupo = new Grupo();
                $grupo->nombre = $request->input('nombreGrupo');
                $grupo->save();
                //crear nuevas relaciones si no existen en la tabla ClienteGrupo
                foreach ($clientesSeleccionados as $elemento) {
                    $cliente = new ClienteGrupo();
                    $cliente->cliente_id = $clientesSeleccionados[$elemento];
                    $cliente->grupo_id = $grupo->id;
                    $cliente->save();
                }
                //crear nuevas relaciones en la tabla EtiquetaGrupo
                foreach ($opcionesSeleccionadas as $elemento) {
                    $etiqueta = new EtiquetaGrupo();
                    $etiqueta->etiqueta_id = $opcionesSeleccionadas[$elemento];
                    $etiqueta->grupo_id = $grupo->id;
                    $etiqueta->save();
                }
            }
            
            return redirect()->route('clientes');
        }
        // MARCAS 
        public function marcas(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $marcas = Marca::where('empresas_id', $empresas_id)->paginate(15);
            // Retornar la vista con las tiendas y productos
            return view('marcas', compact('marcas'));
        }
        
        public function crearMarcas(Request $request){
            // Obtener el usuario autenticado

            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la marca. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el nombre de la marca ya existe en la base de datos
            $existingMarca = Marca::where('descripcion', $request->input('nombreMarca'))->first();
            if ($existingMarca) {
                // La marca ya existe
                return response()->json(['message' => 'La marca ya existe'], 400);
            }
            // Crear la nueva marca
            $marca = new Marca();
            $marca->descripcion = $request->input('nombreMarca');
            $marca->empresas_id = $user->empresas_id;
        
            $marca->save();
            // 'Marca registrada exitosamente'
            return response()->json(['message' => 'Marca registrada exitosamente', 'marca' => $marca], 201);
        }
        
        public function editarMarcas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede editar la marca. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            $marcaId = $request->input('marcaId');
            // Buscar la marca por ID
            $marca = Marca::find($marcaId);
        
            // Verificar si la marca existe
            if (!$marca) {
                return response()->json(['message' => 'Marca no encontrada.'], 404);
            }
        
            // Verificar si la marca pertenece a la empresa del usuario
            if ($marca->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para editar esta marca.'], 403);
            }
        
            // Actualizar los datos de la marca
            $marca->descripcion = $request->input('nombreMarcaEditar');
            $marca->save();
        
            return response()->json(['message' => 'Marca actualizada exitosamente', 'marca' => $marca], 200);
        }
        
        public function eliminarMarcas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede eliminar la marca. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            // Buscar la marca por ID
            $marca = Marca::find($request->input('idMarca'));
        
            // Verificar si la marca existe
            if (!$marca) {
                return response()->json(['message' => 'Marca no encontrada.'], 404);
            }
        
            // Verificar si la marca pertenece a la empresa del usuario
            if ($marca->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para eliminar esta marca.'], 403);
            }
        
            // Eliminar la marca
            $marca->delete();
        
            return response()->json(['message' => 'Marca eliminada exitosamente.'], 200);
        }
    // MEDIDAS 
        public function medidas(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $medidas = Medida::where('empresas_id', $empresas_id)->paginate(10);
            
            // Retornar la vista con las tiendas y productos
            return view('medidas',compact('medidas'));
        }
        public function crearMedidas(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la medida. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Medida::where('descripcion', $request->input('nombreMedidas'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $medidas = new Medida();
            $medidas->descripcion = $request->input('nombreMedida');
            $medidas->empresas_id = $user->empresas_id ;



            $medidas->save();

            // 'Producto registrado exitosamente'
            return response()->json(['message' => $medidas], 201);
        }
        public function editarMedidas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede editar la medida. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            $medidaId = $request->input('medidaId');
            // Buscar la marca por ID
            $medida = Medida::find($medidaId);
        
            // Verificar si la marca existe
            if (!$medida) {
                return response()->json(['message' => 'Medida no encontrada.'], 404);
            }
        
            // Verificar si la marca pertenece a la empresa del usuario
            if ($medida->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para editar esta medida.'], 403);
            }
        
            // Actualizar los datos de la marca
            $medida->descripcion = $request->input('nombreMedidaEditar');
            $medida->save();
        
            return response()->json(['message' => 'Medida actualizada exitosamente', 'medida' => $medida], 200);
        }
        
        public function eliminarMedidas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede eliminar la medida. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            // Buscar la marca por ID
            $medidas = Medida::find($request->input('medidaId'));
        
            // Verificar si la marca existe
            if (!$medidas) {
                return response()->json(['message' => 'Medida no encontrada.'], 404);
            }
        
            // Verificar si la marca pertenece a la empresa del usuario
            if ($medidas->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para eliminar esta medida.'], 403);
            }
        
            // Eliminar la marca
            $medidas->delete();
        
            return response()->json(['message' => 'Medida eliminada exitosamente.'], 200);
        }
    // CATEGORIAS 
        public function categorias(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $categorias = Categoria::where('empresas_id', $empresas_id)->paginate(10);

            // Retornar la vista con las tiendas y productos
            return view('categorias',compact('categorias'));
        }
        public function crearCategorias(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la imagen. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Categoria::where('descripcion', $request->input('nombreCategoria'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $categoria = new Categoria();
            $categoria->descripcion = $request->input('nombreCategoria');
            $categoria->empresas_id = $user->empresas_id ;

            $categoria->save();
            // 'Producto registrado exitosamente'
            return response()->json(['message' => $categoria], 201);
        }

        public function editarCategorias(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede editar la categoria. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            $categoriaId = $request->input('categoriaId');
            // Buscar la categoria por ID
            $categoria = Categoria::find($categoriaId);
        
            // Verificar si la categoria existe
            if (!$categoria) {
                return response()->json(['message' => 'Categoria no encontrada.'], 404);
            }
        
            // Verificar si la categoria pertenece a la empresa del usuario
            if ($categoria->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para editar esta categoria.'], 403);
            }
        
            // Actualizar los datos de la categoria
            $categoria->descripcion = $request->input('nombreCategoriaEditar');
            $categoria->save();
        
            return response()->json(['message' => 'Categoria actualizada exitosamente', 'categoria' => $categoria], 200);
        }
        
        public function eliminarCategorias(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede eliminar la categoria. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            // Buscar la categoria por ID
            $categoria = Categoria::find($request->input('categoriaId'));
        
            // Verificar si la categoria existe
            if (!$categoria) {
                return response()->json(['message' => 'Categoria no encontrada.'], 404);
            }
        
            // Verificar si la categoria pertenece a la empresa del usuario
            if ($categoria->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para eliminar esta Categoria.'], 403);
            }
        
            // Eliminar la categoria
            $categoria->delete();
        
            return response()->json(['message' => 'Categoria eliminada exitosamente.'], 200);
        }
    // LINEAS 
        public function lineas(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $lineas = Linea::where('empresas_id', $empresas_id)->paginate(10);

            // Retornar la vista con las tiendas y productos
            return view('lineas',compact('lineas'));
        }
        public function crearLineas(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la imagen. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Linea::where('descripcion', $request->input('nombreLinea'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $linea = new Linea();
            $linea->descripcion = $request->input('nombreLinea');
            $linea->empresas_id = $user->empresas_id ;



            $linea->save();

            // 'Producto registrado exitosamente'
            return response()->json(['message' => $linea], 201);
        }

        public function editarLineas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede editar la linea. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            $lineaId = $request->input('lineaId');
            // Buscar la linea por ID
            $linea = Linea::find($lineaId);
        
            // Verificar si la linea existe
            if (!$linea) {
                return response()->json(['message' => 'Linea no encontrada.'], 404);
            }
        
            // Verificar si la linea pertenece a la empresa del usuario
            if ($linea->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para editar esta linea.'], 403);
            }
        
            // Actualizar los datos de la linea
            $linea->descripcion = $request->input('nombreLineaEditar');
            $linea->save();
        
            return response()->json(['message' => 'Linea actualizada exitosamente', 'linea' => $linea], 200);
        }
        
        public function eliminarLineas(Request $request){
            // Obtener el usuario autenticado

        
            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede eliminar la linea. Usuario no autenticado o sin empresa asignada.'], 403);
            }
        
            // Buscar la linea por ID
            $linea = Linea::find($request->input('lineaId'));
        
            // Verificar si la linea existe
            if (!$linea) {
                return response()->json(['message' => 'Linea no encontrada.'], 404);
            }
        
            // Verificar si la linea pertenece a la empresa del usuario
            if ($linea->empresas_id != $user->empresas_id) {
                return response()->json(['message' => 'No tiene permiso para eliminar esta Linea.'], 403);
            }
        
            // Eliminar la linea
            $linea->delete();
        
            return response()->json(['message' => 'Linea eliminada exitosamente.'], 200);
        }    
    // USUARIOS 
        public function usuarios(){
            // Obtener el usuario autenticado


            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;

            // Obtener los usuarios con el nombre del rol (relacionado)
            $usuarios = User::with('role') // Eager loading de la relación role
                            ->where('empresas_id', $empresas_id)
                            ->paginate(10);

            // Retornar la vista con los usuarios
            return view('usuarios', compact('usuarios'));
        }

        public function crearUsuarios(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la imagen. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Marketplace::where('nombre', $request->input('nombreMarketplace'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $marketplace = new Marketplace();
            $marketplace->codigo = $request->input('codigoMarketplace');
            $marketplace->nombre = $request->input('nombreMarketplace');
            $marketplace->empresas_id = $user->empresas_id ;



            $marketplace->save();

            // 'Producto registrado exitosamente'
            return response()->json(['message' => $marketplace], 201);



        }      
    // permisos 
        public function permisos(){
            // Obtener el usuario autenticado

            // Obtener el empresas_id del usuario autenticado
            $empresas_id = $user->empresas_id;
            $clientes = Cliente::where('empresas_id', $empresas_id)->paginate(10);

            // Retornar la vista con las tiendas y productos
            return view('clientes',compact('clientes'));
        }
        public function crearPermisos(Request $request){
            // Obtener el usuario autenticado


            // Asegurarse de que el usuario esté autenticado y tenga una empresa asignada
            if (!$user || !$user->empresas_id) {
                return response()->json(['message' => 'No se puede registrar la imagen. Usuario no autenticado o sin empresa asignada.'], 403);
            }        
            // Verificar si el SKU ya existe en la base de datos
            $existingProduct = Marketplace::where('nombre', $request->input('nombreMarketplace'))->first();
            if ($existingProduct) {
                // SKU ya existe
                return response()->json(['message' => 'El producto ya existe'], 400);
            }

            // Crear el nuevo producto
            $marketplace = new Marketplace();
            $marketplace->codigo = $request->input('codigoMarketplace');
            $marketplace->nombre = $request->input('nombreMarketplace');
            $marketplace->empresas_id = $user->empresas_id ;



            $marketplace->save();

            // 'Producto registrado exitosamente'
            return response()->json(['message' => $marketplace], 201);



        }         
}
