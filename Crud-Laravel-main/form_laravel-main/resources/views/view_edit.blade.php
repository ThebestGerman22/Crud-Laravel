@extends('layout.site')
@section('conteudo')
<div class="container">
    <h2 style="color:var(--purple)">// EDITAR_CONTATO</h2>
    <form action="{{route('admin.contatos.atualizar', $registro->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="_method" value="put">
        @include('view_form')
        <button class="btn btn-cyan mt-3">ATUALIZAR_DATABASE</button>
    </form>
</div>
@endsection