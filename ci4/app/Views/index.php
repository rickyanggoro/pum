<?= $this->include('layout/header'); ?>

<section class="container-fluid d-flex align-items-center justify-content-start bg-white position-relative overflow-hidden" 
         style="height: 100vh; max-height: 1080px;">

  <img src="<?= base_url('assets/images/bg depan.png'); ?>" 
       class="position-absolute top-0 end-0 w-100 h-100"
       alt="Background" 
       style="object-fit: cover; object-position: right;">

  <div class="text-center text-dark z-3 position-relative"
       style="margin-left: 140px; transform: translateY(-30px);">
       
    <img src="<?= base_url('assets/images/logo_polinela.png'); ?>" 
         alt="Logo Polinela" 
         class="mb-3" 
         style="width: 120px;">

    <h2 class="fw-bold display-4 mb-2">EventNela</h2>
    <p class="fs-4 text-secondary mb-4">Platform Event Politeknik Negeri Lampung</p>

    <div class="d-flex flex-wrap justify-content-center gap-4 mt-3">
      <a href="#events" class="btn px-5 py-3 rounded-pill fw-semibold fs-5 text-white shadow"
         style="background-color: #ff7a00; border: none;">
         <i class="bi bi-calendar-event me-2"></i> Lihat Event
      </a>

      <a href="#about" class="btn px-5 py-3 rounded-pill fw-semibold fs-5 text-white shadow"
         style="background-color: #ff7a00; border: none;">
         <i class="bi bi-info-circle me-2"></i> Tentang Kami
      </a>
    </div>
  </div>

</section>

<!-- EVENT SECTION -->
<section id="events" class="py-5 bg-light">
  <div class="container-fluid px-5">

    <h2 class="fw-bold text-center mb-3">📅 Daftar Event Kampus</h2>
    <h4 class="fw-bold text-center mb-5">Semua Event Kampus POLINELA</h4>

    <div class="row">

      <?php if (!empty($events)) : ?>
        <?php foreach ($events as $e) : ?>

          <div class="col-md-4">
            <div class="card mb-4 shadow border-0 rounded-4">
              
              <img src="<?= base_url('uploads/' . $e['poster']); ?>"
                   class="card-img-top rounded-top-4"
                   style="height:200px; object-fit:cover;">

              <div class="card-body">
                <h5 class="card-title fw-bold"><?= esc($e['judul']); ?></h5>

                <p class="card-text text-muted">
                  📅 <?= date("d M Y", strtotime($e['tanggal'])); ?><br>
                  ⏰ <?= esc($e['waktu'] ?? '-'); ?><br>
                  🏛 <?= esc($e['gedung'] ?? '-'); ?>
                </p>

                <a href="<?= base_url('detail_event/' . $e['id']); ?>" 
                   class="btn btn-sm btn-primary rounded-pill">
                   Lihat Detail
                </a>
              </div>

            </div>
          </div>

        <?php endforeach; ?>

      <?php else : ?>
        <div class="col-12 text-center">
          <div class="alert alert-warning">Belum ada event tersedia.</div>
        </div>
      <?php endif; ?>

    </div>

  </div>
</section>


<section id="about" class="py-5">
  <div class="container-fluid px-5">
    <h2 class="fw-bold text-center mb-4">Tentang EventNela</h2>

    <div class="row justify-content-center align-items-center">

        <div class="col-md-4 text-center mb-4">
        <img src="<?= base_url('assets/images/3.png'); ?>" 
            class="img-fluid rounded shadow"
            style="width: 280px; max-width: 100%;">
        </div>


<div class="col-md-6">
  <p class="lead">
    Logo EventNela dengan huruf “e” tidur berwarna oranye melambangkan energi,
    kreativitas, dan keterhubungan antar kegiatan kampus. Posisi horizontal huruf
    “e” mencerminkan kestabilan dan semangat kolaborasi.
  </p>

  <p class="lead">
    EventNela adalah platform digital Politeknik Negeri Lampung yang memudahkan
    mahasiswa, dosen, dan civitas akademika untuk mengakses informasi kegiatan
    kampus, seperti seminar, lomba, dan workshop, dengan cepat dan mudah.
  </p>

  <p class="lead">
    Platform ini juga membantu organisasi kampus mempromosikan event mereka,
    meningkatkan partisipasi mahasiswa, dan menciptakan budaya kampus yang
    kreatif, inklusif, dan kolaboratif.
  </p>
</div>


    </div>
  </div>
</section>

