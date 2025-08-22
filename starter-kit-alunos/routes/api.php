<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Author;
use App\Models\Book;

// TODO: Implementar suas rotas aqui

/*
 * 📋 Rotas esperadas após implementação:
 * 
 * Autores:
 * GET    /authors              - Listar autores (index)
 * POST   /authors              - Criar autor (store) 
 * GET    /authors/{id}         - Buscar autor (show)
 * PUT    /authors/{id}         - Atualizar autor (update)
 * DELETE /authors/{id}         - Excluir autor (destroy)
 * GET    /authors/{id}/books   - Livros do autor (books)
 * 
 * Livros:
 * GET    /books                - Listar livros (index)
 * POST   /books                - Criar livro (store)
 * GET    /books/{id}           - Buscar livro (show) 
 * PUT    /books/{id}           - Atualizar livro (update)
 * DELETE /books/{id}           - Excluir livro (destroy)
 */

Route::get("/authors", function () {
    return Author::all();
});

Route::post('/authors',function( Request $request){
   $request->validate([
    'name' => ['required','string','Max:255'],
    'bio' => ['required','string', 'Max:1000'],
]);
   $author = Author::create($request->only(['name', 'bio']));
    
    return response()->json($author, 201);
});

 Route::get('/authors/{id}', function ($id) {
    $author = Author::find($id);
    if (!$author) {
        return response()->json(['error' => 'Autor não encontrado'], 404);
    }
    return response()->json($autor,200);
});

