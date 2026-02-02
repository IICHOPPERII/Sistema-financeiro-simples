<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h2 class="h4 mb-0">
                <i class="bi bi-list-ul"></i> Lançamentos Financeiros
            </h2>
            <div class="d-flex gap-2 align-items-center">
                <!-- Botões de Filtro -->
                <div class="btn-group" role="group">
                    <a href="{{ route('lancamentos.index', ['categoria' => 'todos']) }}" 
                       class="btn btn-sm {{ $categoriaFiltro === 'todos' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Todos
                    </a>
                    <a href="{{ route('lancamentos.index', ['categoria' => 'pessoal']) }}" 
                       class="btn btn-sm {{ $categoriaFiltro === 'pessoal' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Pessoal
                    </a>
                    <a href="{{ route('lancamentos.index', ['categoria' => 'empresarial']) }}" 
                       class="btn btn-sm {{ $categoriaFiltro === 'empresarial' ? 'btn-primary' : 'btn-outline-primary' }}">
                        Empresarial
                    </a>
                </div>
                <a href="{{ route('lancamentos.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Novo Lançamento
                </a>
            </div>
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body">
            @if($lancamentos->count() > 0)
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
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lancamentos as $lancamento)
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
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('lancamentos.edit', $lancamento->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('lancamentos.destroy', $lancamento->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Tem certeza que deseja excluir este lançamento?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        title="Excluir">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $lancamentos->links() }}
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
</x-app-layout>
