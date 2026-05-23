<?php

use App\Http\Controllers\ContatoController;

Route::get('/admin/contatos', [ContatoController::class, 'index'])->name('admin.contatos');
Route::get('/admin/contatos/adicionar', [ContatoController::class, 'adicionar'])->name('admin.contatos.adicionar');
Route::post('/admin/contatos/salvar', [ContatoController::class, 'salvar'])->name('admin.contatos.salvar');
Route::get('/admin/contatos/editar/{id}', [ContatoController::class, 'editar'])->name('admin.contatos.editar');
Route::put('/admin/contatos/atualizar/{id}', [ContatoController::class, 'atualizar'])->name('admin.contatos.atualizar');
Route::get('/admin/contatos/deletar/{id}', [ContatoController::class, 'deletar'])->name('admin.contatos.deletar');