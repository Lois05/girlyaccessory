<!DOCTYPE html>
<html lang="fr" class="js">
<head>
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Administration de la boutique en ligne">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('admin-assets/assets/images/favicon.png') }}">
    <title>@yield('title', 'Administration') - Ma Boutique</title>
    <link rel="stylesheet" href="{{ asset('admin-assets/assets/css/dashlite.css?ver=3.2.3') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('admin-assets/assets/css/theme.css?ver=3.2.3') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Vos styles existants (DataTables, etc.) */
        .dataTables_wrapper .dataTables_paginate { display: block !important; visibility: visible !important; margin-top: 20px !important; padding-top: 20px !important; border-top: 1px solid #e5e9f2; text-align: center; }
        .dataTables_wrapper .dataTables_info { display: block !important; visibility: visible !important; float: left; padding-top: 15px; font-size: 0.9rem; color: #526484; }
        .dataTables_wrapper .dataTables_length { display: block !important; visibility: visible !important; float: right; padding-top: 15px; font-size: 0.9rem; }
        .dataTables_wrapper .dataTables_length select { padding: 5px 10px; border-radius: 4px; border: 1px solid #dbdfea; background: white; margin: 0 5px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 8px 15px; margin: 0 3px; border: 1px solid #e5e9f2; border-radius: 6px; background: white; color: #526484 !important; cursor: pointer; display: inline-block; font-size: 0.9rem; transition: all 0.3s; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #0f5e9e; color: white !important; border-color: #0f5e9e; }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover { background: #f5f6fa; border-color: #dbdfea; transform: translateY(-2px); }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: #0b4a7d; color: white !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled { opacity: 0.5; cursor: not-allowed; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover { transform: none; background: white; }
        .dataTables_filter { margin-bottom: 15px; }
        .dataTables_filter input { padding: 8px 15px; border-radius: 6px; border: 1px solid #dbdfea; background: white; margin-left: 10px; width: 250px; }
        .dataTables_filter input:focus { border-color: #0f5e9e; outline: none; box-shadow: 0 0 0 3px rgba(15,94,158,0.1); }
        .pagination, .pagination-wrapper, .pagination-links { display: none !important; }
        @media (max-width: 768px) { .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_length { float: none; text-align: center; margin-bottom: 10px; } .dataTables_filter input { width: 100%; margin-left: 0; margin-top: 10px; } }
    </style>
    @stack('styles')
</head>
<body class="nk-body ui-rounder has-sidebar">
    <div class="nk-app-root">
        <div class="nk-main">
            <!-- Sidebar (inchangée) -->
            <div class="nk-sidebar is-light nk-sidebar-fixed" data-content="sidebarMenu">
                <div class="nk-sidebar-element nk-sidebar-head">
    <div class="nk-sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="logo-link nk-sidebar-logo">
            <img class="logo-light logo-img" src="{{ asset('storage/images/logo.jpg') }}" alt="Logo" style="height: 40px;">
            <img class="logo-dark logo-img" src="{{ asset('storage/images/logo.jpg') }}" alt="Logo" style="height: 40px;">
        </a>
    </div>
    <div class="nk-menu-trigger me-n2">
        <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a>
    </div>
</div>
                <div class="nk-sidebar-element">
                    <div class="nk-sidebar-content">
                        <div class="nk-sidebar-menu" data-simplebar>
                            <ul class="nk-menu">
                                <li class="nk-menu-heading"><h6 class="overline-title text-primary-alt">Navigation</h6></li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.dashboard')) active @endif">
                                    <a href="{{ route('admin.dashboard') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-presentation"></em></span><span class="nk-menu-text">Tableau de bord</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.produits.*')) active @endif">
                                    <a href="{{ route('admin.produits.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-box"></em></span><span class="nk-menu-text">Produits</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.categories.*')) active @endif">
                                    <a href="{{ route('admin.categories.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-layers"></em></span><span class="nk-menu-text">Catégories</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.attributs.*')) active @endif">
                                    <a href="{{ route('admin.attributs.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-cc-alt"></em></span><span class="nk-menu-text">Attributs</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.commandes.*')) active @endif">
                                    <a href="{{ route('admin.commandes.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-cart"></em></span><span class="nk-menu-text">Commandes</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.clients.*')) active @endif">
                                    <a href="{{ route('admin.clients.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-users"></em></span><span class="nk-menu-text">Clients</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.avis.*')) active @endif">
                                    <a href="{{ route('admin.avis.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-star"></em></span><span class="nk-menu-text">Avis</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.pages.*')) active @endif">
                                    <a href="{{ route('admin.pages.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-file-docs"></em></span><span class="nk-menu-text">Pages</span></a>
                                </li>
                                <li class="nk-menu-item @if(request()->routeIs('admin.parametres.*')) active @endif">
                                    <a href="{{ route('admin.parametres.index') }}" class="nk-menu-link"><span class="nk-menu-icon"><em class="icon ni ni-setting"></em></span><span class="nk-menu-text">Paramètres</span></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nk-wrap">
                <!-- main header -->
                <div class="nk-header is-light nk-header-fixed">
                    <div class="container-fluid">
                        <div class="nk-header-wrap">
                            <div class="nk-menu-trigger d-xl-none ms-n1 me-3">
                                <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
                            </div>
                            <div class="nk-header-brand d-xl-none">
                                <a href="{{ route('admin.dashboard') }}" class="logo-link">
                                    <img class="logo-light logo-img" src="{{ asset('admin-assets/assets/images/logo.png') }}" srcset="{{ asset('admin-assets/assets/images/logo2x.png') }} 2x" alt="logo">
                                </a>
                            </div>
                            <div class="nk-header-menu is-light">
                                <div class="nk-header-menu-inner">
                                    <ul class="nk-menu nk-menu-main">
                                        <li class="nk-menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                            <a href="{{ route('admin.dashboard') }}" class="nk-menu-link"><span class="nk-menu-text">Dashboard</span></a>
                                        </li>
                                        <li class="nk-menu-item {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}">
                                            <a href="{{ route('admin.produits.index') }}" class="nk-menu-link"><span class="nk-menu-text">Produits</span></a>
                                        </li>
                                        <li class="nk-menu-item {{ request()->routeIs('admin.commandes.*') ? 'active' : '' }}">
                                            <a href="{{ route('admin.commandes.index') }}" class="nk-menu-link"><span class="nk-menu-text">Commandes</span></a>
                                        </li>
                                        <li class="nk-menu-item {{ request()->routeIs('accueil.*') ? 'active' : '' }}">
                                            <a href="{{ route('accueil') }}" class="nk-menu-link"><span class="nk-menu-text">Voir le site</span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="nk-header-tools">
                                <ul class="nk-quick-nav">
                                    <li class="dropdown search-dropdown d-none d-md-block">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown"><em class="icon ni ni-search"></em></a>
                                        <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                            <div class="dropdown-head"><span class="sub-title nk-dropdown-title">Recherche rapide</span></div>
                                            <div class="dropdown-body">
                                                <div class="form-group"><div class="form-control-wrap"><input type="text" class="form-control" id="quick-search" placeholder="Rechercher un produit, une commande..." autocomplete="off"></div></div>
                                                <div id="search-results" class="mt-3" style="display: none;"></div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="dropdown notification-dropdown">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="icon-status icon-status-info">
                                                <em class="icon ni ni-bell"></em>
                                                <span class="badge badge-sm badge-circle bg-warning d-none" id="notification-badge"></span>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                            <div class="dropdown-head"><span class="sub-title nk-dropdown-title">Notifications</span><a href="#" id="mark-all-read">Marquer tout comme lu</a></div>
                                            <div class="dropdown-body"><div class="nk-notification" id="notifications-container"></div></div>
                                            <div class="dropdown-foot center"><a href="{{ route('admin.notifications.index') }}">Voir toutes les notifications</a></div>
                                        </div>
                                    </li>
                                    <li class="dropdown chats-dropdown d-none d-md-block">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="icon-status icon-status-na">
                                                <em class="icon ni ni-comments"></em>
                                                <span class="badge badge-sm badge-circle bg-success d-none" id="message-badge"></span>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-xl dropdown-menu-end">
                                            <div class="dropdown-head"><span class="sub-title nk-dropdown-title">Messages récents</span><a href="{{ route('admin.messages.index') }}">Voir tout</a></div>
                                            <div class="dropdown-body"><div id="messages-container"></div></div>
                                            <div class="dropdown-foot center"><a href="{{ route('admin.messages.index') }}">Tous les messages</a></div>
                                        </div>
                                    </li>
                                    <li class="dropdown language-dropdown d-none d-sm-block">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown"><div class="quick-icon"><em class="icon ni ni-globe fs-5"></em></div></a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <ul class="language-list">
                                                <li><a href="#" class="language-item" data-lang="fr"><em class="icon ni ni-globe me-2" style="color: #667eea;"></em><span class="language-name">Français</span></a></li>
                                                <li><a href="#" class="language-item" data-lang="en"><em class="icon ni ni-globe me-2" style="color: #48bb78;"></em><span class="language-name">English</span></a></li>
                                            </ul>
                                        </div>
                                    </li>
                                    <li class="dropdown user-dropdown">
                                        <a href="#" class="dropdown-toggle nk-quick-nav-icon" data-bs-toggle="dropdown">
                                            <div class="user-toggle">
                                                <div class="user-avatar sm">
                                                    @if(auth()->user()->photo)
                                                        <img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                                    @else
                                                        <span>{{ substr(auth()->user()->prenom ?? 'A', 0, 1) }}{{ substr(auth()->user()->nom ?? 'D', 0, 1) }}</span>
                                                    @endif
                                                </div>
                                                <div class="user-info d-none d-xl-block"><span class="lead-text">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</span><span class="sub-text">{{ auth()->user()->email }}</span></div>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-md dropdown-menu-end">
                                            <div class="dropdown-inner user-card-wrap bg-lighter">
                                                <div class="user-card">
                                                    <div class="user-avatar">@if(auth()->user()->photo)<img src="{{ asset('storage/'.auth()->user()->photo) }}" alt="">@else<span>{{ substr(auth()->user()->prenom ?? 'A', 0, 1) }}{{ substr(auth()->user()->nom ?? 'D', 0, 1) }}</span>@endif</div>
                                                    <div class="user-info"><span class="lead-text">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</span><span class="sub-text">{{ auth()->user()->email }}</span></div>
                                                </div>
                                            </div>
                                            <div class="dropdown-inner">
                                                <ul class="link-list">
                                                    <li><a class="dropdown-item" href="{{ route('admin.profil.index') }}"><em class="icon ni ni-user-alt"></em><span>Mon profil</span></a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.profil.settings') }}"><em class="icon ni ni-setting-alt"></em><span>Paramètres</span></a></li>
                                                    <li><a class="dropdown-item" href="{{ route('admin.profil.activity') }}"><em class="icon ni ni-activity-alt"></em><span>Activité</span></a></li>
                                                    <li><a class="dropdown-item dark-switch" href="#"><em class="icon ni ni-moon"></em><span>Mode sombre</span></a></li>
                                                </ul>
                                            </div>
                                            <div class="dropdown-inner">
                                                <ul class="link-list">
                                                    <li><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="dropdown-item"><em class="icon ni ni-signout"></em><span>Déconnexion</span></button></form></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nk-content nk-content-fluid">
                    <div class="container-xl wide-xl">
                        <div class="nk-content-body">
                            @yield('content')
                        </div>
                    </div>
                </div>

                <div class="nk-footer">
                    <div class="container-fluid">
                        <div class="nk-footer-wrap">
                            <div class="nk-footer-copyright">&copy; {{ date('Y') }} Ma Boutique. Tous droits réservés.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('admin-assets/assets/js/bundle.js?ver=3.2.3') }}"></script>
    <script src="{{ asset('admin-assets/assets/js/scripts.js?ver=3.2.3') }}"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        // Initialisation DataTables
        $(document).ready(function() {
            $('table').each(function() {
                if (!$.fn.dataTable.isDataTable(this)) {
                    $(this).DataTable({
                        language: {
                            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json',
                            search: "🔍 Rechercher :",
                            lengthMenu: "Afficher _MENU_ éléments par page",
                            info: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
                            infoEmpty: "Affichage 0 élément",
                            infoFiltered: "(filtré sur _MAX_ éléments au total)",
                            zeroRecords: "Aucun élément trouvé",
                            paginate: {
                                first: "⏮️ Premier",
                                previous: "◀️ Précédent",
                                next: "Suivant ▶️",
                                last: "Dernier ⏭️"
                            }
                        },
                        responsive: true,
                        pageLength: 10,
                        lengthMenu: [10, 25, 50, 100],
                        order: [[0, 'desc']],
                        paging: true,
                        pagingType: 'full_numbers',
                        searching: true,
                        ordering: true,
                        info: true,
                        serverSide: false,
                        processing: false,
                        drawCallback: function() {
                            $(this).find('td img').each(function() {
                                var src = $(this).attr('src');
                                if (src) $(this).attr('src', src);
                            });
                            $('.pagination').hide();
                        }
                    });
                }
            });
        });

        // Recherche rapide
        let searchTimeout;
        $('#quick-search').on('input', function() {
            clearTimeout(searchTimeout);
            const query = $(this).val();
            if (query.length < 2) {
                $('#search-results').hide();
                return;
            }
            searchTimeout = setTimeout(() => {
                $.get('/admin/search', { q: query }, function(data) {
                    $('#search-results').html(data).show();
                });
            }, 300);
        });

        // Mode sombre
        $('.dark-switch').on('click', function(e) {
            e.preventDefault();
            $('body').toggleClass('dark-mode');
            localStorage.setItem('darkMode', $('body').hasClass('dark-mode'));
        });
        if (localStorage.getItem('darkMode') === 'true') $('body').addClass('dark-mode');

        // Langue
        $('.language-item').on('click', function(e) {
            e.preventDefault();
            const lang = $(this).data('lang');
            console.log('Changer langue:', lang);
        });
    </script>

    <!-- Variables pour le dashboard -->
    <input type="hidden" id="admin-id" value="{{ auth()->user()->id }}">
    <script src="{{ asset('js/admin/dashboard.js') }}"></script>
    <div id="notification-toasts" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

    @stack('scripts')
</body>
</html>
