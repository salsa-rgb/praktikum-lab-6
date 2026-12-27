<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Inventory</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <!-- Bootstrap Icons (used by sidebar & navbar) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: #f4f6fb;
        }
        .app-shell {
            min-height: 100vh;
        }
        .main-content {
            min-width: 0; /* prevents flex overflow on small screens */
        }

        /* Sidebar: fixed in the flex row on large screens */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        /* Below lg: sidebar becomes an off-canvas panel */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                z-index: 1050;
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            z-index: 1040;
        }
        .sidebar-backdrop.show {
            display: block;
        }
    </style>
</head>

<body>

<div class="d-flex app-shell">

    @include('layouts.sidebar')

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="flex-grow-1 main-content">

        @include('layouts.navbar')

        <div class="container-fluid p-3 p-md-4">

            @yield('content')

        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggle');

        function closeSidebar() {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        }

        toggleBtn?.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            backdrop.classList.toggle('show');
        });

        backdrop?.addEventListener('click', closeSidebar);

        // Close sidebar automatically if window is resized back to desktop width
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                closeSidebar();
            }
        });

        // Quick search: live-filter rows of the first table on the current page
        const searchInput = document.getElementById('quickSearch');
        const table = document.querySelector('table');

        if (searchInput && table) {
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            // Row shown when no rows match the query
            const emptyRow = document.createElement('tr');
            const colCount = table.querySelectorAll('thead th').length || 1;
            emptyRow.innerHTML = `<td colspan="${colCount}" class="text-center text-muted py-4">No matching results</td>`;
            emptyRow.style.display = 'none';
            tbody.appendChild(emptyRow);

            searchInput.addEventListener('input', function (e) {
                const query = e.target.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(function (row) {
                    const matches = row.textContent.toLowerCase().includes(query);
                    row.style.display = matches ? '' : 'none';
                    if (matches) visibleCount++;
                });

                emptyRow.style.display = visibleCount === 0 ? '' : 'none';
            });
        }
    });
</script>

</body>
</html>