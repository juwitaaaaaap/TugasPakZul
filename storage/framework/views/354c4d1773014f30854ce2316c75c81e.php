<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bs.min.css">
    <title>Website SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
    body {
        font-family: 'Poppins', sans-serif;
    }
    </style>


</head>
<body>

    <!-- NAVBAR -->
    <div class="container-fluid">
        <div class="row">
            <div class="cols-md-12">
                    <nav class="navbar navbar-expand-lg bg-primary bg-gradient my-4 shadow rounded-3">
                        <div class="container-fluid">
                            <a class="navbar-brand" href="#"><img src="img/logosmk.png" alt="Bootstrap" width="50" height="50"></a>
                                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                    <span class="navbar-toggler-icon"></span>
                                </button>
                                    <a class="navbar-brand">SMKN 4 Tasikmalaya</a>
                                    <div class="col-6"></div>
                                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                                <li class="nav-item"><a class="nav-link <?php echo e(request()->is("/") ? "active" : false); ?>" href="/">Beranda</a></li>
                                                <li class="nav-item"><a class="nav-link <?php echo e(request()->is("profil") ? "active" : false); ?>" href="/profil">Profil</a></li>
                                                <li class="nav-item"><a class="nav-link <?php echo e(request()->is("eskul") ? "active" : false); ?>" href="/eskul">Ekstrakurikuler</a></li>
                                                <li class="nav-item"><a class="nav-link <?php echo e(request()->is("galeri") ? "active" : false); ?>" href="/galeri">Galeri</a></li>
                                                <li class="nav-item"><a class="nav-link <?php echo e(request()->is("kontak") ? "active" : false); ?>" href="/kontak"></a></li>
                                            </ul>
                                        </div>
                        </div>
                    </nav>
            </div>
        </div>

          <div class="row">
            <div class="col-12 text-center">
              <h2>Ekstrakurikuler</h2>
                <div class="row text-center my-3">
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px" src="img/sr.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Safety Riding</h6>
                      </div>
                    </div>
                </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/pramuka.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Pramuka</h6>
                      </div>
                    </div>
                </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/pd.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Perisai Diri</h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/futsal.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Futsal</h6>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row text-center my-3">
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/prm.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>PMR</h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/pks.jpg">
                      </div>
                      <div class="card-body">
                        <h6>PKS</h6>
                      </div>
                  </div>
                </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/futsal.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Futsal</h6>
                      </div>
                  </div>
                </div>
                  <div class="col-3">
                    <div class="card">
                      <div class="card-header">
                        <img width="300px" height="200px"  src="img/voli.jpeg">
                      </div>
                      <div class="card-body">
                        <h6>Voly</h6>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
    </div>

     <footer class="bg-primary">
            <div class="container">
                <div class="row text-md-start">
                    <div class="col-md-3 mb-3">
                        <h6 class="">Alamat</h6>
                            <p>JL.Depok, Sukamenak, Purbaratu</p>
                    </div>
                    <div class="col-md-6 mb-6">
                        <h6 class="">Lokasi</h6>
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131636317395!2d108.25189907421604!3d-7.32993997208828!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sVocational%20School%20District%204%20Tasikmalaya!5e0!3m2!1sen!2sus!4v1755590726801!5m2!1sen!2sus" width="400" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="col-md-3 mb-3">
                        <h6 class="">Media Sosial</h6>
                        <a href="https://www.facebook.com/4smkn" class="nav-link"><i class="bi bi-facebook text-light fs-5"></i> Facebook </a>
                        <a href="https://www.instagram.com/smkn4tasikmalaya/#" class="nav-link"><i class="bi bi-instagram text-danger fs-5"></i> Instagram </a>
                        <a href="#" class="nav-link"><i class="bi bi-youtube text-danger fs-5"></i> Youtube </a>
                    </div>
                </div>
            </div>
        </footer>
    
</body>
</html>



       <?php /**PATH C:\Users\RPS PPLG\Documents\juwita\tugaspakzul\resources\views/eskul.blade.php ENDPATH**/ ?>