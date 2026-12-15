<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUpdateProyectoRequest;
use App\Models\Proyecto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProyectoController extends Controller
{
    /**
     * GET /proyectos : listado con búsqueda (?q=), orden y paginación.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $proyectos = Proyecto::query()
            // when() aplica el filtro SOLO si $q no está vacío.
            ->when($q !== '', function ($query) use ($q) {
                // Se agrupan los dos "like" dentro de un where(function) para que el OR
                // no se mezcle con otras condiciones que se agreguen después.
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('codigo_proyecto', 'like', "%{$q}%");
                });
            })
            ->latest('id')          // más recientes primero; ordenar por id da un orden estable al paginar
            ->paginate(10)          // 10 registros por página
            ->withQueryString();    // conserva ?q= al cambiar de página

        return view('proyectos.index', compact('proyectos', 'q'));
    }

    /**
     * GET /proyectos/create : formulario vacío.
     */
    public function create(): View
    {
        $proyecto = new Proyecto();         // modelo vacío para que _form sirva en crear y editar
        $tipos    = Proyecto::TIPOS;        // las vistas NO consultan nada: todo llega desde aquí
        $estados  = Proyecto::ESTADOS;

        return view('proyectos.create', compact('proyecto', 'tipos', 'estados'));
    }

    /**
     * POST /proyectos : guardar. El Form Request valida antes de entrar al método.
     */
    public function store(StoreUpdateProyectoRequest $request): RedirectResponse
    {
        Proyecto::create($request->validated()); // solo datos validados y permitidos por $fillable

        return redirect()
            ->route('proyectos.index')
            ->with('ok', 'Proyecto creado correctamente.');
    }

    /**
     * GET /proyectos/{proyecto} : detalle. Si el id no existe, Laravel responde 404.
     */
    public function show(Proyecto $proyecto): View
    {
        return view('proyectos.show', compact('proyecto'));
    }

    /**
     * GET /proyectos/{proyecto}/edit : formulario precargado.
     */
    public function edit(Proyecto $proyecto): View
    {
        $tipos   = Proyecto::TIPOS;
        $estados = Proyecto::ESTADOS;

        return view('proyectos.edit', compact('proyecto', 'tipos', 'estados'));
    }

    /**
     * PUT/PATCH /proyectos/{proyecto} : actualizar.
     */
    public function update(StoreUpdateProyectoRequest $request, Proyecto $proyecto): RedirectResponse
    {
        $proyecto->update($request->validated());

        return redirect()
            ->route('proyectos.index')
            ->with('ok', 'Proyecto actualizado correctamente.');
    }

    /**
     * DELETE /proyectos/{proyecto} : eliminar.
     */
    public function destroy(Proyecto $proyecto): RedirectResponse
    {
        $proyecto->delete();

        return redirect()
            ->route('proyectos.index')
            ->with('ok', 'Proyecto eliminado correctamente.');
    }
}