<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medico;

class MedicoController extends Controller
{
    // LISTAR
    public function index()
    {
        $medicos = Medico::all();
        return view('medicos.index', compact('medicos'));
    }

    //  CREAR
    public function create()
    {
        return view('medicos.create');
    }

    // GUARDAR
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'especialidad' => 'required',
        ]);

        $medico = new Medico();
        $medico->nombres = $request->nombres;
        $medico->apellidos = $request->apellidos;
        $medico->especialidad = $request->especialidad;
        $medico->telefono = $request->telefono;

        if ($request->hasFile('foto')) {
            $medico->foto = $request->file('foto')->store('medicos', 'public');
        }

        $medico->save();

        return redirect()->route('admin.medicos.index')
            ->with('mensaje', 'Médico registrado');
    }

    //  EDITAR
    public function edit($id)
    {
        $medico = Medico::findOrFail($id);
        return view('medicos.edit', compact('medico'));
    }

    // ACTUALIZAR
    public function update(Request $request, $id)
    {
        $medico = Medico::findOrFail($id);

        $medico->nombres = $request->nombres;
        $medico->apellidos = $request->apellidos;
        $medico->especialidad = $request->especialidad;
        $medico->telefono = $request->telefono;

        if ($request->hasFile('foto')) {
            $medico->foto = $request->file('foto')->store('medicos', 'public');
        }

        $medico->save();

        return redirect()->route('admin.medicos.index')
            ->with('mensaje', 'Médico actualizado');
    }

    // ELIMINAR
    public function destroy($id)
    {
        Medico::destroy($id);

        return redirect()->route('admin.medicos.index')
            ->with('mensaje', 'Médico eliminado');
    }
}