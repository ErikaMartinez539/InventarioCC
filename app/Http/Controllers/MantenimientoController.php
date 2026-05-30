<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Equipo;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->get();

        return view('mantenimientos.index', compact('mantenimientos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $equipos = Equipo::all();

        return view('mantenimientos.create', compact('equipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'id_equipo' => 'required',
            'tipo_mantenimiento' => 'required',
            'descripcion_falla' => 'required',
            'acciones_realizadas' => 'required',
            'fecha_mantenimiento' => 'required'

        ]);

        Mantenimiento::create($request->all());

        $equipo = Equipo::find($request->id_equipo);

        if($request->tipo_mantenimiento == 'Correctivo'){

            $equipo->estado = 'En mantenimiento';

        }else{

            $equipo->estado = 'Disponible';
        }

        $equipo->save();

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mantenimiento = Mantenimiento::with(
            'equipo.ubicacion'
        )->findOrFail($id);

        return view(
            'mantenimientos.show',
            compact('mantenimiento')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);

        $equipos = Equipo::all();

        return view('mantenimientos.edit', compact(
            'mantenimiento',
            'equipos'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_equipo' => 'required',
            'tipo_mantenimiento' => 'required',
            'descripcion_falla' => 'required',
            'acciones_realizadas' => 'required',
            'fecha_mantenimiento' => 'required'
        ]);

        $mantenimiento = Mantenimiento::findOrFail($id);

        $mantenimiento->update($request->all());

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mantenimiento = Mantenimiento::findOrFail($id);

        $mantenimiento->delete();

        return redirect()
            ->route('mantenimientos.index')
            ->with('success', 'Mantenimiento eliminado correctamente');
    }
}

/**Paleta de colores 1
 * Concrete 525871
 * Warm Steel 857C91
 * Rosewood CD9FA0
 * Peaches cream F2C1A3
 * Dawn F8CCAA
 * 
 * Paleta de colores 2
 * Moolight F0ECDD
 * Frost Blue 8BA3C5
 * Steel 495B7D
 * Storm 23354D
 * Orford Blue 02122F
 */