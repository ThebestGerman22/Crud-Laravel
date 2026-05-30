<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contato;

class ContatoController extends Controller
{
    public function index() {
        $registros = Contato::all();
        return view('view_admin', compact('registros'));
    }

    public function adicionar() {
        return view('view_contatos');
    }

    public function salvar(Request $request) {
        $dados = $request->all();
        if($request->hasFile('imagem')){
            $img = $request->file('imagem');
            $nomeImg = "contato_".rand(1,999).".".$img->extension();
            $img->move(public_path('img/contatos'), $nomeImg);
            $dados['imagem'] = 'img/contatos/'.$nomeImg;
        }
        Contato::create($dados);
        return redirect()->route('admin.contatos');
    }

    public function editar($id) {
        $registro = Contato::find($id);
        return view('view_edit', compact('registro'));
    }

    public function atualizar(Request $request, $id) {
        $dados = $request->all();
        if($request->hasFile('imagem')){
            $img = $request->file('imagem');
            $nomeImg = "contato_".rand(1,999).".".$img->extension();
            $img->move(public_path('img/contatos'), $nomeImg);
            $dados['imagem'] = 'img/contatos/'.$nomeImg;
        }
        Contato::find($id)->update($dados);
        return redirect()->route('admin.contatos');
    }

    public function deletar($id) {
        Contato::find($id)->delete();
        return redirect()->route('admin.contatos');
    }
}
