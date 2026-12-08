<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <!-- Kolom Kiri: Kartu Foto & Identitas Singkat -->
  <div class="col-md-4">
    <div class="card card-primary card-outline">
      <div class="card-body box-profile">
        <div class="text-center">
          <img class="profile-user-img img-fluid img-circle"
            src="<?= base_url('assets/dist/img/profil.png') ?>"
               alt="Foto Profil Mahasiswa">
        </div>

        <h3 class="profile-username text-center mt-3"><?= esc($mahasiswa['nama']) ?></h3>
        <p class="text-muted text-center"><?= esc($mahasiswa['prodi']) ?></p>

        <ul class="list-group list-group-unbordered mb-3">
          <li class="list-group-item">
            <b>NIM</b> <a class="float-right"><?= esc($mahasiswa['nim']) ?></a>
          </li>
          <li class="list-group-item">
            <b>Kelas</b> <a class="float-right"><?= esc($mahasiswa['kelas']) ?></a>
          </li>
          <li class="list-group-item">
            <b>Semester</b> <a class="float-right"><?= esc($mahasiswa['semester']) ?></a>
          </li>
        </ul>

        <a href="<?= base_url('/') ?>" class="btn btn-primary btn-block"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard</a>
      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Detail Biodata Mahasiswa -->
  <div class="col-md-8">
    <div class="card card-primary">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-id-card mr-1"></i> Biodata Lengkap Mahasiswa</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <tbody>
            <tr>
              <th style="width: 35%">Nama Lengkap</th>
              <td><?= esc($mahasiswa['nama']) ?></td>
            </tr>
            <tr>
              <th>Nomor Induk Mahasiswa (NIM)</th>
              <td><?= esc($mahasiswa['nim']) ?></td>
            </tr>
            <tr>
              <th>Program Studi</th>
              <td><?= esc($mahasiswa['prodi']) ?></td>
            </tr>
            <tr>
              <th>Kelas</th>
              <td><?= esc($mahasiswa['kelas']) ?></td>
            </tr>
            <tr>
              <th>Perguruan Tinggi</th>
              <td><?= esc($mahasiswa['kampus']) ?></td>
            </tr>
            <tr>
              <th>Mata Kuliah</th>
              <td><?= esc($mahasiswa['matkul']) ?></td>
            </tr>
            <tr>
              <th>Status Mahasiswa</th>
              <td><span class="badge badge-success"><?= esc($mahasiswa['status']) ?></span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>