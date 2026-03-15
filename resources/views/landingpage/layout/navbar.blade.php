 <header id="header" class="header sticky-top">

    <div class="branding d-flex align-items-cente">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <img src="{{ asset('img/kecilx7.png') }}" style="width:10%; margin-top:10px;">

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="/" class="fw-bold">Beranda</a></li>
            <li class="dropdown">
              <a href="#" class="fw-bold" >
              <span>Bidang Studi</span>
              <i class="bi bi-chevron-down toggle-dropdown"></i>
              </a>

              <ul>

              @foreach($bidang as $b)
              <li>
              <a href="{{ route('bidang.detail',$b->slug) }}">
              {{ $b->nama_bidang }}
              </a>
              </li>
              @endforeach

              </ul>
            </li> 
            <li class="dropdown">
              <a href="#" class="fw-bold" >
              <span>Layanan Jasa</span>
              <i class="bi bi-chevron-down toggle-dropdown"></i>
              </a>

              <ul>

              @foreach($layanan as $l)
              <li>
              <a href="{{ route('layanan.detail',$l->slug) }}">
              {{ $l->layanan }}
              </a>
              </li>
              @endforeach

              </ul>
            </li>
            <li><a href="/karya-siswa" class="fw-bold">Karya Siswa</a></li>
            <li><a href="/testimoni" class="fw-bold">Testimoni</a></li>
            <li><a href="/artikel" class="fw-bold">Artikel</a></li>
            <li><a href="/contact" class="fw-bold">Contact</a></li>
            <li><a href="/login" class="fw-bold">Login</a></li>
           
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>

    </div>

  </header>