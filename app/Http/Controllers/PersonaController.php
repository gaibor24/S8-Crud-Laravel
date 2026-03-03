<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::paginate(15);
        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        return view('personas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:personas,email',
            'fecha_nac' => 'nullable|date',
            'direccion' => 'nullable|string|max:500',
        ]);

        Persona::create($data);
        return redirect()->route('personas.index')->with('success', 'Persona creada.');
    }

    public function show(Persona $persona)
    {
        $persona->load('contactos');
        return view('personas.show', compact('persona'));
    }

    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:personas,email,'.$persona->id,
            'fecha_nac' => 'nullable|date',
            'direccion' => 'nullable|string|max:500',
        ]);

        $persona->update($data);
        return redirect()->route('personas.index')->with('success', 'Persona actualizada.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Persona eliminada.');
    }
}
