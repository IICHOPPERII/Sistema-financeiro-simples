<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">
            <i class="bi bi-pencil"></i> Editar Lançamento Financeiro
        </h2>
    </x-slot>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Editar Lançamento</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('lancamentos.update', $lancamento->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('descricao') is-invalid @enderror" 
                                   id="descricao" 
                                   name="descricao" 
                                   value="{{ old('descricao', $lancamento->descricao) }}" 
                                   required>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="valor" class="form-label">Valor <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">R$</span>
                                <input type="number" 
                                       class="form-control @error('valor') is-invalid @enderror" 
                                       id="valor" 
                                       name="valor" 
                                       value="{{ old('valor', $lancamento->valor) }}" 
                                       step="0.01" 
                                       min="0.01" 
                                       required>
                            </div>
                            @error('valor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                            <select class="form-select @error('tipo') is-invalid @enderror" 
                                    id="tipo" 
                                    name="tipo" 
                                    required>
                                <option value="">Selecione o tipo</option>
                                <option value="entrada" {{ old('tipo', $lancamento->tipo) == 'entrada' ? 'selected' : '' }}>Entrada</option>
                                <option value="saida" {{ old('tipo', $lancamento->tipo) == 'saida' ? 'selected' : '' }}>Saída</option>
                            </select>
                            @error('tipo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Selecione o status</option>
                                <option value="previsto" {{ old('status', $lancamento->status) == 'previsto' ? 'selected' : '' }}>Previsto</option>
                                <option value="confirmado" {{ old('status', $lancamento->status) == 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoria <span class="text-danger">*</span></label>
                            <select class="form-select @error('categoria') is-invalid @enderror" 
                                    id="categoria" 
                                    name="categoria" 
                                    required>
                                <option value="">Selecione a categoria</option>
                                <option value="pessoal" {{ old('categoria', $lancamento->categoria ?? 'pessoal') == 'pessoal' ? 'selected' : '' }}>Pessoal</option>
                                <option value="empresarial" {{ old('categoria', $lancamento->categoria ?? 'pessoal') == 'empresarial' ? 'selected' : '' }}>Empresarial</option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('lancamentos.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Voltar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Atualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
