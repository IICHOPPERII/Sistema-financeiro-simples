<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container-fluid">
        <span class="navbar-text ms-3">
            <i class="bi bi-calendar3"></i> {{ now()->format('d/m/Y H:i') }}
        </span>
        <span class="navbar-text ms-auto me-3">
            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
        </span>
    </div>
</nav>
