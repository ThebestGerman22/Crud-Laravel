@extends('layout.site')
@section('conteudo')
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <h2 style="color:var(--cyan)">// LISTA_CONTATOS</h2>
        <a href="{{route('admin.contatos.adicionar')}}" class="btn btn-cyan">+ ADICIONAR</a>
    </div>
    <table class="table table-dark">
        <thead><tr style="color:var(--purple)"><th>ID</th><th>FOTO</th><th>NOME</th><th>CEL</th><th>TIPO</th><th>AÇÕES</th></tr></thead>
        <tbody>
            @foreach($registros as $r)
            <tr>
                <td>{{$r->id}}</td>
                <td><img src="{{asset($r->imagem)}}" width="40" style="border:1px solid var(--purple)"></td>
                <td>{{$r->nome}}</td>
                <td>{{$r->cel}}</td>
                <td><span style="color:var(--cyan)">{{$r->tipo}}</span></td>
                <td>
                    <a href="{{route('admin.contatos.editar', $r->id)}}" class="text-warning">Editar</a> |
                    <a href="{{route('admin.contatos.deletar', $r->id)}}" class="text-danger">Excluir</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection