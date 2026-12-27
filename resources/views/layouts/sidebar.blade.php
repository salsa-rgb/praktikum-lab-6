@php
    $menu = [
        ['route' => 'dashboard',           'icon' => 'bi-speedometer2',       'label' => 'Dashboard'],
        ['route' => 'products.index',      'icon' => 'bi-box',                'label' => 'Products'],
        ['route' => 'categories.index',    'icon' => 'bi-tags',               'label' => 'Categories'],
        ['route' => 'suppliers.index',     'icon' => 'bi-truck',              'label' => 'Suppliers'],
        ['route' => 'stock-ins.index',     'icon' => 'bi-box-arrow-in-down',  'label' => 'Stock In'],
        ['route' => 'stock-outs.index',    'icon' => 'bi-box-arrow-up',       'label' => 'Stock Out'],
        ['route' => 'replenishments.index','icon' => 'bi-graph-up-arrow',     'label' => 'Replenishment'],
    ];
@endphp

<div class="d-flex flex-column flex-shrink-0 text-white p-3 sidebar" id="sidebar" style="background:#12172b;">

    <div class="d-flex align-items-center justify-content-between mb-4 px-1">
        <div class="d-flex align-items-center">
            <div class="d-flex align-items-center justify-content-center rounded-3 me-2"
                 style="width:38px; height:38px; background:#3b6ef6;">
                <i class="bi bi-boxes fs-5"></i>
            </div>
            <span class="fs-5 fw-semibold">Smart Inventory</span>
        </div>

        <button type="button" class="btn btn-sm btn-outline-light d-lg-none" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <ul class="nav nav-pills flex-column mb-auto gap-1">
        @foreach ($menu as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <li class="nav-item">
                <a href="{{ route($item['route']) }}"
                   class="nav-link d-flex align-items-center gap-2 rounded-3 px-3 py-2 {{ $active ? 'active' : 'text-white-50' }}"
                   style="{{ $active ? 'background:#3b6ef6; color:#fff;' : '' }}">
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            </li>
        @endforeach
    </ul>

</div>

<script>
    document.getElementById('sidebarClose')?.addEventListener('click', function () {
        document.getElementById('sidebar')?.classList.remove('show');
        document.getElementById('sidebarBackdrop')?.classList.remove('show');
    });
</script>