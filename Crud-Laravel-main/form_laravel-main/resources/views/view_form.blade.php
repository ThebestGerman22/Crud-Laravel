<div class="mb-3">
    <label>> nome_contato</label>
    <input type="text" name="nome" class="form-control" value="{{$registro->nome ?? ''}}" required>
</div>
<div class="mb-3">
    <label>> celular_tel</label>
    <input type="text" name="cel" class="form-control" value="{{$registro->cel ?? ''}}" required>
</div>
<div class="mb-3">
    <label>> categoria_tipo</label>
    <select name="tipo" class="form-select">
        <option value="Pessoal" {{(isset($registro) && $registro->tipo == 'Pessoal') ? 'selected' : ''}}>Pessoal</option>
        <option value="Trabalho" {{(isset($registro) && $registro->tipo == 'Trabalho') ? 'selected' : ''}}>Trabalho</option>
        <option value="Urgente" {{(isset($registro) && $registro->tipo == 'Urgente') ? 'selected' : ''}}>Urgente</option>
    </select>
</div>
<div class="mb-3">
    <label>> foto_contato</label>
    <input type="file" name="imagem" class="form-control">
</div>