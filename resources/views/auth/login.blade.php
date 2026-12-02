<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="adminHMD authentication page">
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <title>Login | Aplikasi Pegawai</title>

  <link rel="icon" type="image/png"
      href="{{ asset('assets/images/logopyk.png') }}?v=2">
</head>

<body class="auth-body">
  <button class="icon-button theme-toggle auth-theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
    <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
  </button>

  <main class="auth-page">
    <section class="auth-card">
      <form class="needs-validation" novalidate>

        {{-- LOGO DAN IDENTITAS APLIKASI --}}
        <div class="mb-4 text-center">
          <div class="mb-3">
            <img src="{{ asset('assets/images/logopyk.png') }}?v=1"
                 alt="Logo SIMPEG"
                 class="img-fluid"
                 style="width: 85px; height: 85px; object-fit: contain;">
          </div>

          <p class="eyebrow mb-1">Selamat Datang di Aplikasi Pegawai</p>
          <p class="eyebrow mb-2">RSUD dr. Adnaan WD Payakumbuh</p>

          <h1 class="h3 mb-1">Login</h1>
          <p class="text-muted mb-0">Silakan masuk ke akun Anda.</p>
        </div>

        {{-- USERNAME --}}
        <div class="mb-3">
          <label class="form-label" for="loginUsername">Username</label>
          <input class="form-control" id="loginUsername" type="text" required>
          <div class="invalid-feedback">Enter a valid username.</div>
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <label class="form-label" for="loginPassword">Password</label>
          </div>

          <input class="form-control" id="loginPassword" type="password" minlength="6" required>
          <div class="invalid-feedback">Password must be at least 6 characters.</div>
        </div>

        <button class="btn btn-primary w-100" type="submit">
          <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
          Masuk
        </button>

      </form>
    </section>
  </main>

  <script src="../assets/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>
