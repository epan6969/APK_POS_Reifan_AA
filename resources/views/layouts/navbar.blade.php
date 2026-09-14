<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<nav class="navbar navbar-expand-lg navbar-pos">
  <div class="container-fluid px-4">
    <a class="navbar-brand" href="{{ route('dashboard') }}">
      <span class="brand-mark"></span>
      <span class="brand-text">restoran makanan</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
        </li>
      @if(auth()->user()->role === 'admin' || auth()->user()->role_id == 1)
        <li class="nav-item">
          <a class="nav-link {{ Request::is('admin/users') ? 'active' : '' }}" href="{{ route('admin.users') }}">Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('jenis') ? 'active' : '' }}" href="{{ route('jenis.index') }}">Jenis</a>
        </li>
      @endif
        <li class="nav-item">
          <a class="nav-link {{ Request::is('produk') ? 'active' : '' }}" href="{{ route('produk.index') }}">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('penjualan') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">Penjualan</a>
        </li>
        
      </ul> 
     
      <li class="nav-item">
          <a class="nav-link {{ Request::is('tentang') ? 'active' : '' }}" href="{{ route('tentang.index') }}">Tentang</a>
        </li>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item d-flex align-items-center user-chip">
          <span class="avatar-dot">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
          <span>{{ auth()->user()->name ?? 'User' }}</span>
         
        </li>
        
        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST" class="px-1 mt-2 mt-lg-0">
            @csrf
            <button class="btn btn-sm btn-outline-danger w-100" type="submit">Logout</button>
          </form>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  .navbar-pos {
    background: #1c2b2b;
    padding: 0.65rem 0;
    border-bottom: 3px solid #2e7d5b;
  }

  .navbar-pos .navbar-brand {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    color: #f2f4f2;
    font-size: 1.05rem;
    letter-spacing: 0.2px;
  }

  .brand-mark {
    width: 30px;
    height: 30px;
    display: grid;
    place-items: center;
    background: #2e7d5b;
    color: #fff;
    font-weight: 700;
    border-radius: 6px;
    font-size: 0.95rem;
  }

  .brand-text strong { color: #6fd7a8; font-weight: 700; }

  .navbar-pos .nav-link {
    color: #b7c2be;
    padding: 0.55rem 0.9rem;
    margin-right: 0.15rem;
    font-size: 0.925rem;
    border-bottom: 2px solid transparent;
    transition: color 0.15s ease, border-color 0.15s ease;
  }

  .navbar-pos .nav-link:hover {
    color: #ffffff;
  }

  .navbar-pos .nav-link.active {
    color: #6fd7a8;
    border-bottom-color: #6fd7a8;
    font-weight: 500;
  }

  .navbar-pos .navbar-toggler {
    border-color: #3a4b48;
  }

  .navbar-pos .navbar-toggler-icon {
    filter: invert(1);
  }

  .navbar-pos .navbar-collapse {
    background: #1c2b2b;
  }

  .user-chip {
    background: #26362f;
    color: #e6ece9;
    border: 1px solid #3a4b48;
    border-radius: 999px;
    padding: 0.3rem 0.85rem;
    font-size: 0.9rem;
    gap: 0.5rem;
  }

  .avatar-dot {
    width: 24px;
    height: 24px;
    display: grid;
    place-items: center;
    background: #2e7d5b;
    color: #fff;
    border-radius: 50%;
    font-size: 0.75rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  @media (max-width: 991.98px) {
    .navbar-pos .navbar-collapse {
      padding: 0.75rem 1rem;
      border-radius: 8px;
      margin-top: 0.5rem;
    }
    .navbar-pos .nav-link.active {
      border-bottom: none;
      border-left: 3px solid #6fd7a8;
      padding-left: 0.7rem;
    }
    .user-chip {
      margin-top: 0.6rem;
      width: fit-content;
    }
  }
</style>