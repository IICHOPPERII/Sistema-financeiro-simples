<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h2>
            
            <!-- Botões de Filtro -->
            <div class="btn-group" role="group">
                <a href="{{ route('dashboard', ['categoria' => 'todos']) }}" 
                   class="btn btn-sm {{ $categoriaFiltro === 'todos' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Todos
                </a>
                <a href="{{ route('dashboard', ['categoria' => 'pessoal']) }}" 
                   class="btn btn-sm {{ $categoriaFiltro === 'pessoal' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Pessoal
                </a>
                <a href="{{ route('dashboard', ['categoria' => 'empresarial']) }}" 
                   class="btn btn-sm {{ $categoriaFiltro === 'empresarial' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Empresarial
                </a>
            </div>
        </div>
    </x-slot>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <h5 class="card-title text-success">
                        <i class="bi bi-arrow-down-circle"></i> Entradas Confirmadas
                    </h5>
                    <h2 class="text-success">R$ {{ number_format($entradasConfirmadas, 2, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">
                        <i class="bi bi-arrow-up-circle"></i> Saídas Confirmadas
                    </h5>
                    <h2 class="text-danger">R$ {{ number_format($saidasConfirmadas, 2, ',', '.') }}</h2>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card {{ $saldoFinal >= 0 ? 'border-primary' : 'border-warning' }}">
                <div class="card-body">
                    <h5 class="card-title {{ $saldoFinal >= 0 ? 'text-primary' : 'text-warning' }}">
                        <i class="bi bi-wallet2"></i> Saldo Final
                    </h5>
                    <h2 class="{{ $saldoFinal >= 0 ? 'text-primary' : 'text-warning' }}">
                        R$ {{ number_format($saldoFinal, 2, ',', '.') }}
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Últimos Lançamentos</h5>
                    <a href="{{ route('lancamentos.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle"></i> Novo Lançamento
                    </a>
                </div>
                <div class="card-body">
                    @if($ultimosLancamentos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Descrição</th>
                                        <th>Valor</th>
                                        <th>Tipo</th>
                                        <th>Status</th>
                                        <th>Categoria</th>
                                        <th>Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ultimosLancamentos as $lancamento)
                                        <tr>
                                            <td>{{ $lancamento->descricao }}</td>
                                            <td>
                                                <span class="badge {{ $lancamento->tipo == 'entrada' ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $lancamento->tipo == 'entrada' ? '+' : '-' }} R$ {{ number_format($lancamento->valor, 2, ',', '.') }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($lancamento->tipo == 'entrada')
                                                    <span class="badge bg-success">Entrada</span>
                                                @else
                                                    <span class="badge bg-danger">Saída</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($lancamento->status == 'confirmado')
                                                    <span class="badge bg-primary">Confirmado</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Previsto</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(($lancamento->categoria ?? 'pessoal') == 'pessoal')
                                                    <span class="badge bg-info">Pessoal</span>
                                                @else
                                                    <span class="badge bg-secondary">Empresarial</span>
                                                @endif
                                            </td>
                                            <td>{{ $lancamento->created_at->format('d/m/Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('lancamentos.index') }}" class="btn btn-outline-primary">
                                Ver Todos os Lançamentos
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-3">Nenhum lançamento cadastrado ainda.</p>
                            <a href="{{ route('lancamentos.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Criar Primeiro Lançamento
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

