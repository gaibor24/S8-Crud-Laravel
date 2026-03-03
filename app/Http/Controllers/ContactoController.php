<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\Persona;
use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index(Persona $persona)
    {
        $contactos = $persona->contactos()->paginate(15);
        return view('personas.contactos.index', compact('persona', 'contactos'));
    }

    public function create(Persona $persona)
    {
        return view('personas.contactos.create', compact('persona'));
    }

    public function store(Request $request, Persona $persona)
    {
        $data = $request->validate([
            'tipo' => 'required|in:fijo,movil,trabajo,otro',
            'numero' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
        ]);
        $data['persona_id'] = $persona->id;
        Contacto::create($data);

        return redirect()->route('personas.contactos.index', $persona)->with('success', 'Contacto agregado.');
    }

    public function show(Persona $persona, Contacto $contacto)
    {
        return view('personas.contactos.show', compact('persona', 'contacto'));
    }

    public function edit(Persona $persona, Contacto $contacto)
    {
        return view('personas.contactos.edit', compact('persona', 'contacto'));
    }

    public function update(Request $request, Persona $persona, Contacto $contacto)
    {
        $data = $request->validate([
            'tipo' => 'required|in:fijo,movil,trabajo,otro',
            'numero' => 'required|string|max:50',
            'descripcion' => 'nullable|string',
        ]);

        $contacto->update($data);
        return redirect()->route('personas.contactos.index', $persona)->with('success', 'Contacto actualizado.');
    }

    public function destroy(Persona $persona, Contacto $contacto)
    {
        $contacto->delete();
        return redirect()->route('personas.contactos.index', $persona)->with('success', 'Contacto eliminado.');
    }
}
