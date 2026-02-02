<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Exibe o dashboard com os dados financeiros do usuário
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $categoriaFiltro = $request->get('categoria', 'todos'); // 'todos', 'pessoal', 'empresarial'

        // Query base para filtro de categoria
        $baseQuery = $user->lancamentos();
        if ($categoriaFiltro !== 'todos') {
            $baseQuery->where('categoria', $categoriaFiltro);
        }

        // Calcula entradas confirmadas
        $entradasConfirmadas = (clone $baseQuery)
            ->where('tipo', 'entrada')
            ->where('status', 'confirmado')
            ->sum('valor');

        // Calcula saídas confirmadas
        $saidasConfirmadas = (clone $baseQuery)
            ->where('tipo', 'saida')
            ->where('status', 'confirmado')
            ->sum('valor');

        // Calcula saldo final
        $saldoFinal = $entradasConfirmadas - $saidasConfirmadas;

        // Busca últimos 5 lançamentos
        $ultimosLancamentos = (clone $baseQuery)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'entradasConfirmadas',
            'saidasConfirmadas',
            'saldoFinal',
            'ultimosLancamentos',
            'categoriaFiltro'
        ));
    }
}
