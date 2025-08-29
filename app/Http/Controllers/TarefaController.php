<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    /**
     * Exibir lista de tarefas.
     */
    public function index()
    {
        $tarefas = Tarefa::all();
        return view('tarefas.index', compact('tarefas'));
    }

    /**
     * Mostrar formulário de criação.
     */
    public function create()
    {
        return view('tarefas.create');
    }

    /**
     * Salvar nova tarefa no banco.
     */
     public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255'
        ]);

        Tarefa::create($request->all());

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa criada com sucesso!');
    }

    /**
     * Exibir uma tarefa específica.
     */
    public function show(Tarefa $tarefa)
    {
        return view('tarefas.show', compact('tarefa'));
    }

    /**
     * Mostrar formulário de edição.
     */
    public function edit(Tarefa $tarefa)
    {
        return view('tarefas.edit', compact('tarefa'));
    }

    /**
     * Atualizar uma tarefa existente.
     */
    public function update(Request $request, Tarefa $tarefa)
    {
        $request->validate([
            'titulo' => 'required|string|max:255'
        ]);

        $tarefa->update($request->all());

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    /**
     * Remover uma tarefa.
     */
    public function destroy(Tarefa $tarefa)
    {
        $tarefa->delete();

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa excluída com sucesso!');
    }
}
