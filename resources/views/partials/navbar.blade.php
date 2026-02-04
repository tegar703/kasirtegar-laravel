          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
<div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
  <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
    <i class="bx bx-menu bx-sm"></i>
  </a>
</div>

<div class="navbar-nav-right d-flex align-items-center w-100" id="navbar-collapse">
  <!-- Search -->
  <div class="navbar-nav align-items-center flex-grow-1">
    <div class="d-flex align-items-center navbar-search-wrapper w-100" style="max-width: 600px; background: rgba(255,255,255,0.15); border-radius: 4px;">
        <i class="bx bx-search fs-4 lh-0 me-2 text-white"></i>
        <input
            type="text"
            class="form-control border-0 shadow-none bg-transparent placeholder-white text-white"
            placeholder="Cari..."
            aria-label="Cari..."
        />
    </div>
  </div>
  <!-- /Search -->

    <!-- User Profile & Avatar -->
    <li class="nav-item navbar-dropdown dropdown-user dropdown">
      <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown">
        <div class="d-flex align-items-center text-white me-3">
             <div class="text-end me-2 d-none d-md-block">
                <span class="fw-bold d-block">{{ Auth::user()->name ?? 'Admin' }}</span>
                <small class="text-white-50">{{ Auth::user()->role ?? 'Admin' }}</small>
            </div>
            <div class="avatar avatar-online">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=EFEBE9&color=795548" alt class="w-px-40 h-auto rounded-circle" />
            </div>
        </div>
      </a>
      <ul class="dropdown-menu dropdown-menu-end">
        <li>
            <div class="dropdown-item">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name ?? 'Admin' }}&background=EFEBE9&color=795548" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="fw-semibold d-block">{{ Auth::user()->name ?? 'Admin' }}</span>
                        <small class="text-muted">{{ Auth::user()->role ?? 'Admin' }}</small>
                    </div>
                </div>
            </div>
        </li>
        <li><div class="dropdown-divider"></div></li>
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-item text-danger">
                    <i class="bx bx-power-off me-2"></i>
                    <span class="align-middle">Keluar</span>
                </button>
            </form>
        </li>
      </ul>
    </li>
  </ul>
</div>
</nav>
