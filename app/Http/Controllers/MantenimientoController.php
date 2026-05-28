<?php

namespace App\Http\Controllers;

use App\Models\Mantenimiento;
use App\Models\Equipo;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')->get();

        return view('mantenimientos.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipo::all();

        return view('mantenimientos.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        Mantenimiento::create($request->all());

        return redirect()->route('mantenimientos.index');
    }

    public function edit($id)
    {
        $mantenimiento = Mantenimiento::find($id);
        $equipos = Equipo::all();

        return view('mantenimientos.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, $id)
    {
        $mantenimiento = Mantenimiento::find($id);
        $mantenimiento->update($request->all());

        return redirect()->route('mantenimientos.index');
    }

    public function destroy($id)
    {
        Mantenimiento::find($id)->delete();

        return redirect()->route('mantenimientos.index');
    }
}