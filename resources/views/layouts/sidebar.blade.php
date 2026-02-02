<div class="bg-dark text-white d-flex flex-column" style="width: 250px; min-height: 100vh; position: fixed; left: 0; top: 0;">
    <div class="p-3 border-bottom">
        <h4 class="mb-0">
            <i class="bi bi-wallet2"></i> Sistema Financeiro
        </h4>
    </div>
    
    <nav class="nav flex-column px-3 flex-grow-1 py-3">
        <a class="nav-link text-white mb-2 rounded {{ request()->routeIs('dashboard') ? 'bg-primary' : 'hover-bg-secondary' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <a class="nav-link text-white mb-2 rounded {{ request()->routeIs('lancamentos.index') ? 'bg-primary' : 'hover-bg-secondary' }}" href="{{ route('lancamentos.index') }}">
            <i class="bi bi-list-ul"></i> Lançamentos
        </a>
        
        <a class="nav-link text-white mb-2 rounded {{ request()->routeIs('lancamentos.create') ? 'bg-primary' : 'hover-bg-secondary' }}" href="{{ route('lancamentos.create') }}">
            <i class="bi bi-plus-circle"></i> Novo Lançamento
        </a>
        
        <a class="nav-link text-white mb-2 rounded {{ request()->routeIs('profile.*') ? 'bg-primary' : 'hover-bg-secondary' }}" href="{{ route('profile.edit') }}">
            <i class="bi bi-person"></i> Meu Perfil
        </a>
        
        <hr class="text-white my-3">
        
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link text-white text-start border-0 bg-transparent w-100 rounded mb-2">
                <i class="bi bi-box-arrow-right"></i> Sair
            </button>
        </form>
    </nav>
    
    <div class="p-3 border-top mt-auto">
        <div class="text-muted small">
            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
        </div>
        <div class="text-muted small">
            {{ Str::limit(Auth::user()->email, 20) }}
        </div>
    </div>
</div>
