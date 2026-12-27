@php
    $initials = collect(explode(' ', Auth::user()->name))
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<nav class="navbar navbar-expand-lg bg-white border-bottom px-3 px-md-4 py-3">

    <div class="container-fluid p-0">

        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-light rounded-3 d-lg-none" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div>
                <div class="text-muted small d-none d-sm-block">Smart Inventory Replenishment</div>
                <span class="navbar-brand fw-semibold mb-0 fs-5">@yield('page-title', 'Dashboard')</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">

            <div class="position-relative d-none d-md-block">
                <i class="bi bi-search position-absolute text-muted" style="left:12px; top:9px;"></i>
                <input type="text" id="quickSearch" class="form-control ps-5 rounded-3 bg-light border-0"
                       style="width: 220px;" placeholder="Quick search...">
            </div>

            <button class="btn btn-light rounded-circle position-relative flex-shrink-0" style="width:38px; height:38px;">
                <i class="bi bi-bell"></i>
            </button>

            <div class="d-flex align-items-center justify-content-center rounded-circle text-white fw-semibold flex-shrink-0"
                 style="width:38px; height:38px; background:#3b6ef6;">
                {{ $initials }}
            </div>

        </div>

    </div>

</nav>