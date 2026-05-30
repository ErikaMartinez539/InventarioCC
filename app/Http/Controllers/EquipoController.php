<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;
use App\Models\Ubicacion;

class EquipoController extends Controller
{
    
    public function index()
    {
        $equipos = Equipo::with('ubicacion')->get();

        
        return view('equipos.index', compact('equipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ubicaciones = Ubicacion::all();

        return view('equipos.create', compact('ubicaciones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_equipo' => 'required',
            'num_serie' => 'required|unique:equipos',
            'marca' => 'required',
            'modelo' => 'required',
            'caracteristicas' => 'required',
            'estado' => 'required',
            'ubicacion_id' => 'required'
        ]);

        Equipo::create($request->all());

        return redirect()
       ->route('equipos.index')
       ->with('success', 'Equipo registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $equipo = Equipo::with('ubicacion', 'mantenimientos')
                        ->findOrFail($id);

        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $equipo = Equipo::findOrFail($id);

        $ubicaciones = Ubicacion::all();

        return view('equipos.edit', compact(
            'equipo',
            'ubicaciones'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tipo_equipo' => 'required',
            'num_serie' => 'required|unique:equipos,num_serie,' . $id . ',id_equipo',
            'marca' => 'required',
            'modelo' => 'required',
            'caracteristicas' => 'required',
            'estado' => 'required',
            'ubicacion_id' => 'required'
        ]);

        $equipo = Equipo::findOrFail($id);

        $equipo->update($request->all());

        return redirect()
       ->route('equipos.index')
       ->with('success', 'Equipo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $equipo = Equipo::findOrFail($id);

        $equipo->delete();

        return redirect()->route('equipos.index');
    }
}
