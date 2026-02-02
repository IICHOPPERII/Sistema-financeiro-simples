<?php

namespace App\Http\Controllers;

use App\Models\Lancamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LancamentoController extends Controller
{
    /**
     * Exibe a listagem de lançamentos.
     */
    public function index(Request $request)
    {
        $categoriaFiltro = $request->get('categoria', 'todos'); // 'todos', 'pessoal', 'empresarial'
        
        $query = Auth::user()->lancamentos();
        
        // Aplicar filtro de categoria
        if ($categoriaFiltro !== 'todos') {
            $query->where('categoria', $categoriaFiltro);
        }
        
        $lancamentos = $query
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString(); // Mantém os parâmetros de query na paginação
        
        return view('lancamentos.index', compact('lancamentos', 'categoriaFiltro'));
    }

    /**
     * Exibe o formulário para criar um novo lançamento.
     */
    public function create()
    {
        return view('lancamentos.create');
    }

    /**
     * Armazena um novo lançamento no banco de dados.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:entrada,saida',
            'status' => 'required|in:previsto,confirmado',
            'categoria' => 'required|in:pessoal,empresarial',
        ]);

        $validated['user_id'] = Auth::id();

        Lancamento::create($validated);

        return redirect()->route('lancamentos.index')
            ->with('success', 'Lançamento cadastrado com sucesso!');
    }

    /**
     * Exibe um lançamento específico.
     */
    public function show(string $id)
    {
        $lancamento = Auth::user()->lancamentos()->findOrFail($id);
        return view('lancamentos.show', compact('lancamento'));
    }

    /**
     * Exibe o formulário para editar um lançamento.
     */
    public function edit(string $id)
    {
        $lancamento = Auth::user()->lancamentos()->findOrFail($id);
        return view('lancamentos.edit', compact('lancamento'));
    }

    /**
     * Atualiza um lançamento no banco de dados.
     */
    public function update(Request $request, string $id)
    {
        $lancamento = Auth::user()->lancamentos()->findOrFail($id);

        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:entrada,saida',
            'status' => 'required|in:previsto,confirmado',
            'categoria' => 'required|in:pessoal,empresarial',
        ]);

        $lancamento->update($validated);

        return redirect()->route('lancamentos.index')
            ->with('success', 'Lançamento atualizado com sucesso!');
    }

    /**
     * Remove um lançamento do banco de dados.
     */
    public function destroy(string $id)
    {
        $lancamento = Auth::user()->lancamentos()->findOrFail($id);
        $lancamento->delete();

        return redirect()->route('lancamentos.index')
            ->with('success', 'Lançamento excluído com sucesso!');
    }
}
