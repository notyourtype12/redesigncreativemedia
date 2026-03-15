<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">

    <!-- Logo besar -->
    <div class="sidebar-brand normal-logo">
      <a href="{{ url('/admin/dashboard') }}">
        <img src="{{ asset('img/kecilx7.png') }}" alt="Logo Kecil" style="height:50px; margin-left:5px; margin-top:15px;">
      </a>
    </div>

    <!-- Logo kecil -->
    <div class="sidebar-brand sidebar-brand-sm collapsed-logo">
      
    </div>

    <ul class="sidebar-menu" style="margin-top: 10px;">
      <li><a href="{{ url('/admin/dashboard') }}" class="nav-link"><i class="fas fa-home"></i><span>Beranda</span></a></li>
      <li><a class="nav-link" href="{{ url('/admin/bidangstudi') }}"><i class="fas fa-graduation-cap"></i><span>Bidang Studi</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/karyasiswa') }}"><i class="fas fa-paint-brush"></i><span>Karya Siswa</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/artikel') }}"><i class="fas fa-newspaper"></i><span>Artikel</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/testimoni') }}"><i class="fas fa-comment-dots"></i><span>Testimoni</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/layananjasa') }}"><i class="fas fa-cog"></i><span>Layanan Jasa</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/teams') }}"><i class="fas fa-user"></i><span>Teams</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/partner') }}"><i class="fas fa-handshake"></i><span>Partner</span></a></li>
      <li><a class="nav-link" href="{{ url('admin/contact') }}"><i class="fas fa-address-book"></i><span>Contact</span></a></li>
    </ul>

  </aside>
</div>

<style>
  .collapsed-logo { display: none; }
  body.sidebar-mini .normal-logo { display: none !important; }
  body.sidebar-mini .collapsed-logo { display: block !important; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>