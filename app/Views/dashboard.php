<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Info Boxes (Statistik Ringkas) -->
<div class="row">
  <div class="col-lg-3 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3>40</h3>
        <p>Total SKS Diambil</p>
      </div>
      <div class="icon">
        <i class="fas fa-book"></i>
      </div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3>3.80</h3>
        <p>Indeks Prestasi (IPK)</p>
      </div>
      <div class="icon">
        <i class="fas fa-chart-line"></i>
      </div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3>11</h3>
        <p>Mata Kuliah Aktif</p>
      </div>
      <div class="icon">
        <i class="fas fa-laptop-code"></i>
      </div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>

  <div class="col-lg-3 col-6">
    <div class="small-box bg-danger">
      <div class="inner">
        <h3>Aktif</h3>
        <p>Status Perkuliahan</p>
      </div>
      <div class="icon">
        <i class="fas fa-user-check"></i>
      </div>
      <a href="<?= base_url('profil') ?>" class="small-box-footer">Detail Mahasiswa <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<!-- Jadwal Mata Kuliah -->
<div class="row">
  <div class="col-12">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i> Jadwal Mata Kuliah</h3>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped table-sm">
            <thead class="thead-dark">
              <tr>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Ruang</th>
                <th>Kd MK</th>
                <th>Mata Kuliah</th>
                <th>Dosen</th>
                <th>Jenis</th>
                <th>Kode Kelas</th>
                <th>Google Classroom ID</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Selasa</td><td>07:30:00</td><td>09:10:00</td><td>C.6</td><td>KB338</td><td>Desain Sistem Informasi</td><td>Prastuti Sulistyorini, M.Kom</td><td>Teori</td><td>3P51</td><td>-</td></tr>
              <tr><td>Selasa</td><td>09:15:00</td><td>10:55:00</td><td>A1.2</td><td>KK164</td><td>Sistem Informasi Akuntansi</td><td>TRIA TITIANA, M.Si.Akt.</td><td>Teori</td><td>3P51</td><td>-</td></tr>
              <tr><td>Selasa</td><td>11:00:00</td><td>12:40:00</td><td>D1.1</td><td>KB214</td><td>Pemrograman Berbasis Web II</td><td>Taufiqurrohman</td><td>Teori</td><td>3P51</td><td>-</td></tr>
              <tr><td>Selasa</td><td>13:00:00</td><td>14:40:00</td><td>LAB 5</td><td>KB214</td><td>Pemrograman Berbasis Web II</td><td>Taufiqurrohman</td><td>Praktek</td><td>3P51A</td><td>-</td></tr>
              <tr><td>Rabu</td><td>07:30:00</td><td>09:10:00</td><td>LAB 3</td><td>KB353</td><td>Pengembangan Kecerdasan Buatan</td><td>Eko Budi Susanto, M.Kom</td><td>Praktek</td><td>3P51A</td><td>-</td></tr>
              <tr><td>Rabu</td><td>11:00:00</td><td>12:40:00</td><td>D1.1</td><td>KB343</td><td>Statistik</td><td>Tri Pudji Wahjuningsih, M.Si</td><td>Teori</td><td>3P51</td><td>-</td></tr>
              <tr><td>Rabu</td><td>13:00:00</td><td>14:40:00</td><td>D1.1</td><td>KB343</td><td>Statistik</td><td>Tri Pudji Wahjuningsih, M.Si</td><td>Teori</td><td>3P51</td><td>-</td></tr>
              <tr><td>Kamis</td><td>11:00:00</td><td>12:40:00</td><td>LAB 3</td><td>KB317</td><td>Pengelolaan DBMS</td><td>ENY JUMIATI, M.Kom</td><td>Praktek</td><td>3P51A</td><td>-</td></tr>
              <tr><td>Kamis</td><td>13:00:00</td><td>14:40:00</td><td>LAB 3</td><td>KB342</td><td>Fundamental ERP</td><td>ENY JUMIATI, M.Kom</td><td>Praktek</td><td>3P51A</td><td>-</td></tr>
              <tr><td>Jumat</td><td>07:30:00</td><td>09:10:00</td><td>LAB 4</td><td>KB340</td><td>Jaringan Komputer</td><td>Wahyu Setianto, M.Kom</td><td>Praktek</td><td>3P51A</td><td>-</td></tr>
              <tr><td>Jumat</td><td>09:15:00</td><td>10:55:00</td><td>BHS 1</td><td>PK003</td><td>Bahasa Inggris II</td><td>RISKI SULISTIYANINGSIH, M.Hum</td><td>Teori</td><td>3P51</td><td>-</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>