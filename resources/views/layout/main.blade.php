<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="{{ asset('assets/') }}"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>@yield('title')</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon/favicon.ico') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('img/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('img/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('img/favicon/site.webmanifest') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->

    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <!-- endbuild -->

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->
    @yield('page-styles')

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="{{ asset('assets/js/config.js') }}"></script>
  </head>

  <body>
    @include('partials.page_loading')
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.html" class="app-brand-link">
              <span class="app-brand-logo demo">
              </span>
              <span class="app-brand-text demo menu-text fw-bold ms-2"><img src="{{ asset('img/logo/logo.png') }}" alt="Logo" class="img-fluid"></span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
            </a>
          </div>

          <div class="menu-divider mt-0"></div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboards -->
            @if(($authProfil ?? '') === 'commis')
            <li class="menu-item {{ request()->routeIs('commis.espace') ? 'active' : '' }}">
              <a href="{{ route('commis.espace') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-smile" style="color: #7367f0;"></i>
                <div class="text-truncate">Mon espace</div>
              </a>
            </li>
            <li class="menu-item {{ request()->routeIs('commis.historique') ? 'active' : '' }}">
              <a href="{{ route('commis.historique') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-history" style="color: #28c76f;"></i>
                <div class="text-truncate">Historique</div>
              </a>
            </li>
            <li class="menu-item {{ request()->routeIs('commis.alertes') ? 'active' : '' }}">
              <a href="{{ route('commis.alertes') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell" style="color: #ff9f43;"></i>
                <div class="text-truncate">Alertes</div>
                @if(!empty($commisAlertesCount))
                  <div class="badge rounded-pill bg-danger ms-auto">{{ $commisAlertesCount }}</div>
                @endif
              </a>
            </li>
            @else
            @peut('dashboard')
            <li class="menu-item {{ request()->routeIs('dashboard') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-home-smile" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Dashboards">Tableau de bord</div>

              </a>
              <ul class="menu-sub">
               <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                  <a href="{{ route('dashboard') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Analytics">Analytics</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            <!-- Layouts -->
            @peut('flotte.voir', 'flotte.gerer')
            <li class="menu-item {{ request()->routeIs('camions.index', 'camions.show', 'vehicules.depenses*', 'sorties_groupees.*', 'depenses.liste', 'fiches_sortie.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-layout" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Layouts">Gestion Flotte PGF</div>
              </a>

              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('camions.index', 'vehicules.depenses*') ? 'active' : '' }}">
                  <a href="{{ route('camions.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Depenses & Fiche de Sortie</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('sorties_groupees.index', 'sorties_groupees.show', 'sorties_groupees.creer', 'sorties_groupees.depenses*') ? 'active' : '' }}">
                  <a href="{{ route('sorties_groupees.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Fiches de sorties Groupés</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('depenses.liste') ? 'active' : '' }}">
                  <a href="{{ route('depenses.liste') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Historique des Dépenses</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('fiches_sortie.*') ? 'active' : '' }}">
                  <a href="{{ route('fiches_sortie.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Historique des Sorties</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('transferts.liste', 'transferts.clients', 'transferts.financier', 'flotte.voir', 'flotte.gerer')
            <li class="menu-item {{ request()->routeIs('transferts.*') || request()->routeIs('clients.*') || request()->routeIs('transferts_ponts.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-transfer-alt" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Layouts">Gestion des transferts</div>
              </a>

              <ul class="menu-sub">
                @peut('transferts.liste')
                <li class="menu-item {{ request()->routeIs('transferts.*') && !request()->routeIs('transferts.financier.*') ? 'active' : '' }}">
                  <a href="{{ route('transferts.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Liste des transferts</div>
                  </a>
                </li>
                @endpeut
                @peut('flotte.voir', 'flotte.gerer', 'transferts.liste')
                <li class="menu-item {{ request()->routeIs('transferts_ponts.*') ? 'active' : '' }}">
                  <a href="{{ route('transferts_ponts.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Transfert d'un pont vers un autre</div>
                  </a>
                </li>
                @endpeut
                @peut('transferts.clients')
                <li class="menu-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                  <a href="{{ route('clients.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Liste des clients</div>
                  </a>
                </li>
                @endpeut
                @peut('transferts.financier')
                <li class="menu-item {{ request()->routeIs('transferts.financier.*') ? 'active' : '' }}">
                  <a href="{{ route('transferts.financier.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Without menu">Gestion Financière des transferts</div>
                  </a>
                </li>
                @endpeut
              </ul>
            </li>
            @endpeut

            @peut('fiches.liste', 'fiches.creer', 'fiches.modifier', 'fiches.decharger')
           <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-export" style="color: #00cfe8;"></i>
                <div class="text-truncate" data-i18n="Weighbridges">Fiche de Sorties</div>
              </a>

              <ul class="menu-sub" style="list-style: none;">
                <li class="menu-item" style="list-style: none;">
                  <a href="{{ route('fiches_sortie.dechargees') }}" class="menu-link">
                    <i class="bx bxs-check-circle me-2 text-success"></i>
                    <div class="text-truncate" data-i18n="Weighbridges list">Fiches déchargées</div>
                  </a>
                </li>
                <li class="menu-item" style="list-style: none;">
                  <a href="{{ route('fiches_sortie.non_dechargees') }}" class="menu-link">
                    <i class="bx bxs-time-five me-2 text-warning"></i>
                    <div class="text-truncate" data-i18n="Weighbridges list">Fiches non déchargées</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('tickets.tous', 'tickets.locaux', 'tickets.en_attente', 'tickets.unipalm')
             <li class="menu-item {{ request()->routeIs('tickets.*') ? 'open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-map" style="color: #00cfe8;"></i>
                <div class="text-truncate" data-i18n="Weighbridges">Tickets</div>
                @if(($ticketsEnAttenteCount ?? 0) > 0)
                  <div class="badge rounded-pill bg-danger ms-auto">{{ $ticketsEnAttenteCount }}</div>
                @endif
              </a>

              <ul class="menu-sub">
                @peut('tickets.tous', 'tickets.unipalm')
                <li class="menu-item {{ request()->routeIs('tickets.index') && request('statut') !== 'en_attente' ? 'active' : '' }}">
                  <a href="{{ route('tickets.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Weighbridges list">Mes tickets Unipalm</div>
                  </a>
                </li>
                @endpeut
                @peut('tickets.locaux')
                <li class="menu-item {{ request()->routeIs('tickets.locaux') ? 'active' : '' }}">
                  <a href="{{ route('tickets.locaux') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Weighbridges list">Mes tickets Hévéas</div>
                  </a>
                </li>
                @endpeut
                @peut('tickets.en_attente')
                <li class="menu-item {{ request()->routeIs('tickets.index') && request('statut') === 'en_attente' ? 'active open' : '' }}">
                  <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div class="text-truncate" data-i18n="Weighbridges list">Mes tickets en attente</div>
                    @if(($ticketsEnAttenteCount ?? 0) > 0)
                      <span class="badge rounded-pill bg-danger ms-auto">{{ $ticketsEnAttenteCount }}</span>
                    @endif
                  </a>
                  <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('tickets.index') && request('statut') === 'en_attente' && request('type') === 'professionnel' ? 'active' : '' }}">
                      <a href="{{ route('tickets.index', ['statut' => 'en_attente', 'type' => 'professionnel']) }}" class="menu-link">
                        <div class="text-truncate">Tickets professionnels</div>
                        @if(($ticketsEnAttenteProfessionnelCount ?? 0) > 0)
                          <span class="badge rounded-pill bg-danger ms-auto">{{ $ticketsEnAttenteProfessionnelCount }}</span>
                        @endif
                      </a>
                    </li>
                    <li class="menu-item {{ request()->routeIs('tickets.index') && request('statut') === 'en_attente' && request('type') === 'particulier' ? 'active' : '' }}">
                      <a href="{{ route('tickets.index', ['statut' => 'en_attente', 'type' => 'particulier']) }}" class="menu-link">
                        <div class="text-truncate">Tickets particuliers</div>
                        @if(($ticketsEnAttenteParticulierCount ?? 0) > 0)
                          <span class="badge rounded-pill bg-danger ms-auto">{{ $ticketsEnAttenteParticulierCount }}</span>
                        @endif
                      </a>
                    </li>
                  </ul>
                </li>
                @endpeut
                @peut('tickets.unipalm')
                <li class="menu-item {{ request()->routeIs('tickets.unipalm') ? 'active' : '' }}">
                  <a href="{{ route('tickets.unipalm') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Weighbridges list">Mes Tickets Unipalm</div>
                  </a>
                </li>
                @endpeut
              </ul>
            </li>
            @endpeut

            @peut('ponts.liste', 'ponts.gerer', 'ponts.stocks', 'ponts.prix')
            <li class="menu-item {{ request()->routeIs('ponts.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-map" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="Weighbridges">Gestion ponts PGF</div>
              </a>

              <ul class="menu-sub">
                @peut('ponts.liste', 'ponts.gerer', 'ponts.stocks')
                <li class="menu-item {{ request()->routeIs('ponts.index') ? 'active' : '' }}">
                  <a href="{{ route('ponts.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Weighbridges list">Liste des ponts</div>
                  </a>
                </li>

                <li class="menu-item {{ request()->routeIs('ponts.sorties') ? 'active' : '' }}">
                  <a href="{{ route('ponts.sorties') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Sorties">Sorties</div>
                  </a>
                </li>
                @endpeut

                @peut('ponts.prix', 'ponts.gerer')
                <li class="menu-item {{ request()->routeIs('ponts.prix_unitaires.*') ? 'active' : '' }}">
                  <a href="{{ route('ponts.prix_unitaires.index') }}" class="menu-link">
                    <div class="text-truncate">Prix unitaire</div>
                  </a>
                </li>
                @endpeut
              </ul>
            </li>
            @endpeut

           

        <!--<li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-map" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Weighbridges">Gestion Stocks PGF</div>
              </a>

              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('stocks_pgf.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Weighbridges list">Stocks</div>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="{{ route('stocks_pgf.sorties') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Sorties">Sorties de stock</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('stocks_pgf.bordereaux') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Sorties">Bordereau de stock</div>
                  </a>
                </li>
              </ul>
            </li>-->


      
            <!-- Front Pages -->
            @peut('pesage.liste', 'pesage.creer')
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-store" style="color: #ea5455;"></i>
                <div class="text-truncate" data-i18n="Front Pages">Pesage</div>
                <div class="badge rounded-pill bg-label-primary text-uppercase fs-tiny ms-auto">{{ $peseesTodayCount }}</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('pesees.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Pesages">Liste des pesées</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('finances.vue', 'finances.montant_pisteur', 'finances.montant_hors_pgf', 'finances.montant_particulier', 'finances.sorties', 'finances.recus', 'finances.salaires')
             <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-box" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="User interface">Gestion financière</div>
              </a>
              <ul class="menu-sub">
            <!--  <li class="menu-item {{ request()->routeIs('effectuer_paiement.*') ? 'active' : '' }}">
                  <a href="{{ route('effectuer_paiement.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Effectuer un paiement</div>
                  </a>
                </li>-->

             <!--   <li class="menu-item {{ request()->routeIs('solde_chef_equipe.*') ? 'active' : '' }}">
                  <a href="{{ route('solde_chef_equipe.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Token chef d'équipe</div>
                  </a>
                </li>-->
              <li class="menu-item {{ request()->routeIs('gestionfinanciere.montant_agent', 'gestionfinanciere.agent.*') && ! request()->boolean('hors_pgf') ? 'active' : '' }}">
                  <a href="{{ route('gestionfinanciere.montant_agent') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Pisteur PGF</div>
                  </a>
                </li>

                <li class="menu-item {{ request()->routeIs('gestionfinanciere.montant_agent', 'gestionfinanciere.agent.*') && request()->boolean('hors_pgf') ? 'active' : '' }}">
                  <a href="{{ route('gestionfinanciere.montant_agent', ['hors_pgf' => 1]) }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Autres Pisteurs</div>
                  </a>
                </li>

                <li class="menu-item {{ request()->routeIs('gestionfinanciere.montant_particulier', 'gestionfinanciere.particulier.*') ? 'active' : '' }}">
                  <a href="{{ route('gestionfinanciere.montant_particulier') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Agents Particuliers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.synthese_produit') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Synthèse par produit</div>
                  </a>
                </li>
                  <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_chef_chargeur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant chef chargeur</div>
                  </a>
                </li>
                 <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_fournisseur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Fournisseur</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_transporteur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Transporteur</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Soldes</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.sorties') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Demande de sortie</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.recus.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Reçu de paiement</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.chauffeurs_salaires.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Gestion Salaires Chauffeurs</div>
                  </a>
                </li>
               <!-- <li class="menu-item">
                  <a href="ui-badges.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Badges">Badges</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>
            @endpeut

            @peut('paiements.effectuer', 'paiements.historique')
            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-box" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="User interface">Gestion paiements</div>
              </a>
              <ul class="menu-sub">
            
              <li class="menu-item">
                  <a href="{{ route('effectuer_paiement.index', ['statut' => 'tous']) }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Effectuer un paiement</div>
                  </a>
                </li>

             <!--   <li class="menu-item {{ request()->routeIs('gestionfinanciere.montant_particulier', 'gestionfinanciere.particulier.*') ? 'active' : '' }}">
                  <a href="{{ route('gestionfinanciere.montant_particulier') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Agents Particuliers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.synthese_produit') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Synthèse par produit</div>
                  </a>
                </li>
                  <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_chef_chargeur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant chef chargeur</div>
                  </a>
                </li> 
                 <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_fournisseur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Fournisseur</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.montant_transporteur') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Montant Transporteur</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Soldes</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.sorties') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Demande de sortie</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.recus.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Reçu de paiement</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('gestionfinanciere.chauffeurs_salaires.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Alerts">Gestion Salaires Chauffeurs</div>
                  </a>
                </li>-->
               <!-- <li class="menu-item">
                  <a href="ui-badges.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Badges">Badges</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>
            @endpeut

            <!-- Apps & Pages -->
            @peut('pisteurs.pgf', 'pisteurs.autres', 'chargeurs.chefs', 'chargeurs.liste', 'chauffeurs.gerer', 'transporteurs.gerer', 'bilan.camion', 'usines.gerer')
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Gestions</span>
            </li>
            @endpeut

            @peut('pisteurs.pgf')
            <li class="menu-item {{ request()->routeIs('agents.index') && ! request()->boolean('hors_pgf') && in_array(request('sous_groupe'), ['professionnel', 'particulier'], true) ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Authentications">Gestion des Pisteurs PGF</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('agents.index') && ! request()->boolean('hors_pgf') && request('sous_groupe') === 'professionnel' ? 'active' : '' }}">
                  <a href="{{ route('agents.index', ['sous_groupe' => 'professionnel']) }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Professionnels</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('agents.index') && ! request()->boolean('hors_pgf') && request('sous_groupe') === 'particulier' ? 'active' : '' }}">
                  <a href="{{ route('agents.index', ['sous_groupe' => 'particulier']) }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Particuliers</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('pisteurs.autres')
            <li class="menu-item {{ request()->routeIs('agents.index') && request()->boolean('hors_pgf') ? 'open active' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-group" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="Authentications">Gestion Autres Pisteurs</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('agents.index') && request()->boolean('hors_pgf') ? 'active' : '' }}">
                  <a href="{{ route('agents.index', ['hors_pgf' => 1]) }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Liste des Autres Pisteurs</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('chargeurs.chefs')
            <li class="menu-item">
              <a href="{{ route('chef_chargeurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-check" style="color: #00cfe8;"></i>
                <div class="text-truncate" data-i18n="ChefChargeurs">Chef des chargeurs</div>
              </a>
            </li>
            @endpeut
            @peut('chargeurs.liste')
            <li class="menu-item">
              <a href="{{ route('chargeurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Chargeurs">Chargeurs</div>
              </a>
            </li>
            @endpeut
            @peut('chauffeurs.gerer')
            <li class="menu-item {{ request()->routeIs('chauffeurs.*') ? 'active' : '' }}">
              <a href="{{ route('chauffeurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-car" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Chauffeurs">Gestion Chauffeurs</div>
              </a>
            </li>
            @endpeut

            @peut('transporteurs.gerer')
            <li class="menu-item {{ request()->routeIs('transporteurs.*') ? 'active' : '' }}">
              <a href="{{ route('transporteurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bus" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Transporteurs">Gestion Transporteurs</div>
              </a>
            </li>
            @endpeut

            @peut('bilan.camion')
            <li class="menu-item {{ request()->routeIs('bilan-vehicule.*') ? 'active' : '' }}">
              <a href="{{ route('bilan-vehicule.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bar-chart-alt-2" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="BilanVehicule">Bilan par camion</div>
              </a>
            </li>
            @endpeut
           <!--  <li class="menu-item {{ request()->routeIs('pisteurs.*') ? 'active' : '' }}">
              <a href="{{ route('pisteurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-leaf" style="color: #3d6fb9;"></i>
                <div class="text-truncate" data-i18n="Pisteurs">Pisteurs</div>
              </a>
            </li>-->
         <!--   Application Planteurs <li class="menu-item">
              <a href="{{ route('planteurs.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-leaf" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="Planteurs">Planteurs</div>
              </a>
            </li>-->

            @peut('usines.gerer')
            <li class="menu-item">
              <a href="{{ route('usines.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-building" style="color: #82868b;"></i>
                <div class="text-truncate" data-i18n="Usines">Usines</div>
              </a>
            </li>
            @endpeut
            <!--  <li class="menu-item">
              <a
                href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/app-kanban.html"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-grid"></i>
                <div class="text-truncate" data-i18n="Kanban">Kanban</div>
                <div class="badge rounded-pill bg-label-primary text-uppercase fs-tiny ms-auto">Pro</div>
              </a>
            </li>-->
            <!-- Pages -->
            <!--<li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-dock-top"></i>
                <div class="text-truncate" data-i18n="Account Settings">Account Settings</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="pages-account-settings-account.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Account">Account</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-account-settings-notifications.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Notifications">Notifications</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-account-settings-connections.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Connections">Connections</div>
                  </a>
                </li>
              </ul>
            </li>-->
            @peut('utilisateurs.liste', 'utilisateurs.admins', 'utilisateurs.gestionnaires', 'utilisateurs.commis', 'utilisateurs.agents', 'utilisateurs.chauffeurs')
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="Authentications">Utilisateurs</div>
              </a>
              <ul class="menu-sub">
                @peut('utilisateurs.liste')
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Tous les utilisateurs</div>
                  </a>
                </li>
                @endpeut
                @peut('utilisateurs.admins')
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.admins') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Administrateurs</div>
                  </a>
                </li>
                @endpeut
                @peut('utilisateurs.gestionnaires')
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.gestionnaires') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Gestionnaires</div>
                  </a>
                </li>
                @endpeut
                @peut('utilisateurs.commis')
                <li class="menu-item">
                  <a href="{{ route('commis.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Commis</div>
                  </a>
                </li>
                @endpeut
                @peut('utilisateurs.chauffeurs')
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.chauffeurs') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Chauffeurs</div>
                  </a>
                </li>
                @endpeut
                @peut('utilisateurs.agents')
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.agents') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Agents</div>
                  </a>
                </li>
                @endpeut
       <!--         <li class="menu-item">
                  <a href="{{ route('utilisateurs.create') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Créer</div>
                  </a>
                </li>-->
              </ul>
            </li>
            @endpeut

            @peut('fournisseurs.gerer')
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-open-alt" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Authentications">Fournisseurs</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('fournisseurs.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Liste des fournisseurs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('services.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Services</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.chauffeurs') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Chauffeurs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('utilisateurs.agents') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Agents</div>
                  </a>
                </li>
       <!--         <li class="menu-item">
                  <a href="{{ route('utilisateurs.create') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Créer</div>
                  </a>
                </li>-->
              </ul>
            </li>
            @endpeut

            @peut('parcs.gerer')
           <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-car" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Authentications">Parcs</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('parcs.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Liste des Parcs</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('approvisionnements.gerer')
            <li class="menu-item {{ request()->routeIs('approvisionnements.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-wallet" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="Authentications">Approvisionnement</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ request()->routeIs('approvisionnements.index') ? 'active' : '' }}">
                  <a href="{{ route('approvisionnements.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Entrées (Crédits)</div>
                  </a>
                </li>
                <li class="menu-item {{ request()->routeIs('approvisionnements.sorties') ? 'active' : '' }}">
                  <a href="{{ route('approvisionnements.sorties') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic">Sorties (Dépenses)</div>
                  </a>
                </li>
              </ul>
            </li>
            @endpeut

            @peut('caisse.gerer')
            <li class="menu-item {{ request()->routeIs('caisse.*') ? 'active' : '' }}">
              <a href="{{ route('caisse.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-wallet" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="Usines">Gestion de caisse</div>
              </a>
            </li>
            @endpeut

            @peut('acces.gerer', 'parametres.systeme')
            <li class="menu-header small text-uppercase"><span class="menu-header-text">System</span></li>
            @endpeut
            @peut('acces.gerer')
            <li class="menu-item {{ request()->routeIs('acces.*') ? 'active' : '' }}">
              <a href="{{ route('acces.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-shield-quarter" style="color: #28c76f;"></i>
                <div class="text-truncate">Gestion des accès</div>
              </a>
            </li>
            @endpeut
            @peut('parametres.systeme')
            <li class="menu-item {{ request()->routeIs('parametres.*') ? 'active' : '' }}">
              <a href="{{ route('parametres.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cog" style="color: #7367f0;"></i>
                <div class="text-truncate">Paramètres</div>
              </a>
            </li>
            @endpeut



         <!--   <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div class="text-truncate" data-i18n="Misc">Misc</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="pages-misc-error.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Error">Error</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="pages-misc-under-maintenance.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Under Maintenance">Under Maintenance</div>
                  </a>
                </li>
              </ul>
            </li>-->
            <!-- Components -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Components</span></li>
            <!-- Cards
            <li class="menu-item">
              <a href="{{ route('groupes.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-group"></i>
                <div class="text-truncate" data-i18n="Basic">Groupe PGF</div>
              </a>
            </li> -->
            @peut('produits.voir', 'produits.creer', 'produits.modifier', 'produits.supprimer')
            <li class="menu-item">
              <a href="{{ route('produits.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-package" style="color: #28c76f;"></i>
                <div class="text-truncate" data-i18n="Basic">Produits</div>
              </a>
            </li>
            @endpeut
            <!-- User interface -->
           



              <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-bus" style="color: #ff9f43;"></i>
                <div class="text-truncate" data-i18n="User interface">Gestion Camions PGF</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('camions.camions_pgf') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Mes camions PGF</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('camions.activites') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Activités</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('camions.revenues') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Revenues camions PGF</div>
                  </a>
                </li>
               <!-- <li class="menu-item">
                  <a href="ui-badges.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Badges">Badges</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>




            {{-- Menu Gestion Particuliers masqué --}}
            @if(false)
            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-group" style="color: #00cfe8;"></i>
                <div class="text-truncate" data-i18n="User interface">Gestion Particuliers</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('particuliers.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Groupe Particuliers</div>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="{{ route('particuliers.agents.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Liste des agents </div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('particuliers.prix.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Badges">Prix Agents Particuliers</div>
                  </a>
                </li>
               <!--  <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>
            @endif



            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-history" style="color: #7367f0;"></i>
                <div class="text-truncate" data-i18n="User interface">Gestion Historique</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="{{ route('financements.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Financements</div>
                  </a>
                </li>

                <li class="menu-item">
                  <a href="{{ route('avances_transporteur.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Avances transporteurs</div>
                  </a>
                </li>
               <!--  <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>


            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-wrench" style="color: #ea5455;"></i>
                <div class="text-truncate" data-i18n="User interface">Paramètres Généraux</div>
              </a>
              <ul class="menu-sub">
              <li class="menu-item {{ request()->routeIs('solde_chef_equipe.*') ? 'active' : '' }}">
                  <a href="{{ route('solde_chef_equipe.index') }}" class="menu-link">
                    <div class="text-truncate" data-i18n="Accordion">Token chef d'équipe</div>
                  </a>
                </li>
               <!--  <li class="menu-item">
                  <a href="ui-buttons.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Buttons">Buttons</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-carousel.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Carousel">Carousel</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-collapse.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Collapse">Collapse</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-dropdowns.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Dropdowns">Dropdowns</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-footer.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Footer">Footer</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-list-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="List Groups">List groups</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-modals.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Modals">Modals</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-navbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Navbar">Navbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-offcanvas.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Offcanvas">Offcanvas</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-pagination-breadcrumbs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Pagination & Breadcrumbs">Pagination &amp; Breadcrumbs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-progress.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Progress">Progress</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-spinners.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Spinners">Spinners</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tabs-pills.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tabs & Pills">Tabs &amp; Pills</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-toasts.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Toasts">Toasts</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-tooltips-popovers.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Tooltips & Popovers">Tooltips &amp; Popovers</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="ui-typography.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Typography">Typography</div>
                  </a>
                </li>-->
              </ul>
            </li>


            <!-- Extended components 
            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-copy"></i>
                <div class="text-truncate" data-i18n="Extended UI">Extended UI</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="extended-ui-perfect-scrollbar.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Perfect Scrollbar">Perfect Scrollbar</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="extended-ui-text-divider.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Text Divider">Text Divider</div>
                  </a>
                </li>
              </ul>
            </li>

            <li class="menu-item">
              <a href="icons-boxicons.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-crown"></i>
                <div class="text-truncate" data-i18n="Boxicons">Boxicons</div>
              </a>
            </li>-->

            <!-- Forms & Tables -->
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Planteurs</span></li>
            <!-- Forms
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div class="text-truncate" data-i18n="Form Elements">Form Elements</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="forms-basic-inputs.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Basic Inputs">Basic Inputs</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="forms-input-groups.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Input groups">Input groups</div>
                  </a>
                </li>
              </ul>
            </li>
           <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-detail"></i>
                <div class="text-truncate" data-i18n="Form Layouts">Form Layouts</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="form-layouts-vertical.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Vertical Form">Vertical Form</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="form-layouts-horizontal.html" class="menu-link">
                    <div class="text-truncate" data-i18n="Horizontal Form">Horizontal Form</div>
                  </a>
                </li>
              </ul>
            </li>-->
            <!-- Form Validation 
            <li class="menu-item">
              <a
                href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/form-validation.html"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-check"></i>
                <div class="text-truncate" data-i18n="Form Validation">Form Validation</div>
                <div class="badge rounded-pill bg-label-primary text-uppercase fs-tiny ms-auto">Pro</div>
              </a>
            </li>-->
            <!-- Tables 
            <li class="menu-item">
              <a href="tables-basic.html" class="menu-link">
                <i class="menu-icon tf-icons bx bx-table"></i>
                <div class="text-truncate" data-i18n="Tables">Tables</div>
              </a>
            </li>-->
            <!-- Data Tables 
            <li class="menu-item">
              <a
                href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/html/vertical-menu-template/tables-datatables-basic.html"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-grid"></i>
                <div class="text-truncate" data-i18n="Datatables">Datatables</div>
                <div class="badge rounded-pill bg-label-primary text-uppercase fs-tiny ms-auto">Pro</div>
              </a>
            </li>
             Misc 
            <li class="menu-header small text-uppercase"><span class="menu-header-text">Misc</span></li>
            <li class="menu-item">
              <a
                href="https://github.com/themeselection/sneat-bootstrap-html-admin-template-free/issues"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-support"></i>
                <div class="text-truncate" data-i18n="Support">Support</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/"
                target="_blank"
                class="menu-link">
                <i class="menu-icon tf-icons bx bx-file"></i>
                <div class="text-truncate" data-i18n="Documentation">Documentation</div>
              </a>
            </li>-->
            @endif
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base bx bx-menu icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center me-auto">
                <div class="nav-item d-flex align-items-center">
                  <span class="w-px-22 h-px-22"><i class="icon-base bx bx-search icon-md"></i></span>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none ps-1 ps-sm-2 d-md-block d-none"
                    placeholder="Search..."
                    aria-label="Search..." />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                @if(($authProfil ?? '') !== 'commis')
                <li class="nav-item lh-1 me-4">
                  <a
                    href="{{ route('tickets.index', ['statut' => 'en_attente']) }}"
                    class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-2"
                    title="Tickets en attente">
                    <i class="bx bx-ticket"></i>
                    <span>En attente</span>
                    <span class="badge bg-danger rounded-pill">{{ $ticketsEnAttenteCount ?? 0 }}</span>
                  </a>
                </li>
                @endif

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  @php
                    $authAvatar = $authIdentite['avatar_url'] ?? asset('img/avatars/default.png');
                    $authName = $authIdentite['name'] ?? ($authChef['nom_complet'] ?? (!empty($peutParametres) ? 'Super administrateur' : 'Chef d\'équipe'));
                    $authRoleLabel = $authIdentite['role_label'] ?? (!empty($peutParametres) ? 'Super administrateur' : 'Chef d\'équipe');
                  @endphp
                  <a
                    class="nav-link dropdown-toggle hide-arrow p-0"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="{{ $authAvatar }}" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="{{ $authAvatar }}" alt class="w-px-40 h-auto rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="mb-0">{{ $authName }}</h6>
                            <small class="text-body-secondary">{{ $authRoleLabel }}</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-user icon-md me-3"></i><span>My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base bx bx-cog icon-md me-3"></i><span>Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 icon-base bx bx-credit-card icon-md me-3"></i
                          ><span class="flex-grow-1 align-middle">Billing Plan</span>
                          <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">
                          <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Déconnexion</span>
                        </button>
                      </form>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Statistiques fiches de sortie (visible sur toutes les pages sauf dashboards) -->
          @if(($authProfil ?? '') !== 'commis' && !request()->routeIs('dashboard') && !request()->routeIs('dashboard.*') && !request()->routeIs('home') && !request()->routeIs('commis.*'))
            <div class="container-xxl container-p-y pb-0">
              @include('partials.fiches_sortie_stats')
            </div>
          @endif

          @if(($authProfil ?? '') !== 'commis')
            @include('partials.solde_chef_equipe_banner')
          @endif

          <!-- Content wrapper -->
            @yield('content')
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->


    <!-- Core JS -->

    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>

    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>

    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->

    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>

    @yield('page-scripts')

    @if(!empty($ticketsSyncNecessaire))
    <script>
      fetch(@json(route('tickets.synchroniser')), {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': @json(csrf_token()),
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        credentials: 'same-origin'
      }).catch(function () {});
    </script>
    @endif
  </body>
</html>
