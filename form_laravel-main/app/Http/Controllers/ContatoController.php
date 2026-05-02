<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contato; 

class ContatoController extends Controller
{
    public function create()
    {
        return view('view_form');
    }

    public function store(Request $req)
    {
        Contato::create($req->all());

        return redirect('/contatos');
    }

    public function index()
    {
        $contatos = Contato::orderBy('id', 'desc')->get();
        return view('view_contatos', compact('contatos'));
    }

    public function admin()
    {
        $contatos = Contato::orderBy('id', 'desc')->get();
        return view('view_admin', compact('contatos'));
    }

    public function edit($id)
    {
        $contato = Contato::findOrFail($id);
        return view('view_edit', compact('contato'));
    }

    public function update(Request $req, $id)
    {
        $contato = Contato::findOrFail($id);
        $contato->update($req->all());

        return redirect('/contatos');
    }

    public function destroy($id)
    {
        $contato = Contato::findOrFail($id);
        $contato->delete();

        return redirect('/contatos');
    }
}