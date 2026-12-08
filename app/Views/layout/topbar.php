<!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
      </li>
    </ul>

    <!-- Right navbar links (Profil User) -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-user-circle mr-1"></i>
          <span class="font-weight-bold">Khairani Utami</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
          <span class="dropdown-item dropdown-header">NIM: 25.230.0015</span>
          <div class="dropdown-divider"></div>
          <a href="<?= base_url('profil') ?>" class="dropdown-item">
            <i class="fas fa-id-card mr-2"></i> Profil Mahasiswa
          </a>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->