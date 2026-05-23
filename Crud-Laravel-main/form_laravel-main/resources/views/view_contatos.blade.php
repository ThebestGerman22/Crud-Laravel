@extends('layout.site')
@section('conteudo')
<div class="container">
    <h2 style="color:var(--cyan)">// NOVO_CONTATO</h2>
    <form action="{{route('admin.contatos.salvar')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('view_form')
        <button class="btn btn-cyan mt-3">SALVAR_DATABASE</button>
    </form>
</div>
@endsection