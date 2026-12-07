<?php if(empty($connection)){
    header('location:../404');
}else{
if (!empty($_COOKIE['siswa'])) {
    header("Location:./siswa");
    exit();
} elseif (!empty($_COOKIE['pegawai'])) {
    header("Location:./pegawai");
    exit();
} elseif (!empty($_COOKIE['wali_murid'])) {
    header("Location:./wali-murid");
    exit();
}

echo'
<main class="flex-shrink-0 main has-footer s-widodo.com web-page pt-4 pb-3">
    
   <div class="login-wrapper">
    <div class="login-card">

    <div class="school-logo">
      <img src="./sw-content/'.($row_site['site_logo']??'logo.jpg').'" class="img-responsive" height="40">
    </div>
   
    <p class="login-subtitle">Silakan pilih peran dan masuk ke akun Anda</p>

    <span class="role-label">Masuk sebagai</span>
    <div class="role-group">
      <button class="role-btn active" data-role="siswa" onclick="selectRole(this)" type="button">
        <i class="ti ti-user-check" aria-hidden="true"></i>
        <span>Siswa</span>
      </button>

      <!-- <button class="role-btn" data-role="pegawai" onclick="selectRole(this)" type="button">
        <i class="ti ti-briefcase" aria-hidden="true"></i>
        <span>Guru</span>
      </button> -->

      <button class="role-btn" data-role="wali" onclick="selectRole(this)" type="button">
        <i class="ti ti-users" aria-hidden="true"></i>
        <span>Wali murid</span>
      </button>
    </div>

    <div class="hint-box" id="hintBox">
      <i class="ti ti-info-circle" aria-hidden="true"></i>
      Gunakan <strong id="hintId">NISN</strong> dan kata sandi yang diberikan oleh sekolah.
    </div>

    <form class="form-login" role="form" method="post" action="javascript:;" autocomplete="off">
        <input type="hidden" class="role" id="role" name="role" value="siswa" readonly required>
        <div class="mb-3">
        <label class="form-label" for="userId" id="userIdLabel">NISN</label>
        <div class="input-group">
            <span class="input-group-text">
                <i class="ti ti-id-badge-2" id="idIcon" aria-hidden="true"></i>
            </span>
            <input type="text" class="form-control" name="username" id="userId" placeholder="Masukkan NISN Anda" autocomplete="username">
        </div>
        </div>

        <div class="mb-0">
        <label class="form-label" for="password">Kata sandi</label>
        <div class="input-group">
            <span class="input-group-text">
              <i class="ti ti-lock" aria-hidden="true"></i>
            </span>
            <input type="password" class="form-control password" name="password" id="password" placeholder="Masukkan kata sandi" style="border-right: none; border-radius: 0;">
            <button class="eye-toggle" type="button" onclick="togglePass(this)" aria-label="Tampilkan/sembunyikan kata sandi">
                <i class="ti ti-eye" aria-hidden="true"></i>
            </button>
        </div>
        </div>

        <a href="forgot" class="forgot-link">Lupa kata sandi?</a>

        <button class="btn-login" type="submit">
            <i class="ti ti-login" style="font-size:15px; vertical-align:-2px; margin-right:6px" aria-hidden="true"></i>
        Masuk
        </button>
    </form>';
    
    if(($row_site['google_client_active']=='Y')){
    echo'
    <div class="divider-row">
      <hr><span>atau masuk dengan</span><hr>
    </div>

    <button class="btn-google btn-login-google" type="button">
      <svg class="google-icon" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
        <path fill="#EA4335" d="M24 9.5c3.14 0 5.95 1.08 8.16 2.86l6.08-6.08C34.4 3.08 29.5 1 24 1 14.82 1 6.98 6.48 3.26 14.36l7.1 5.52C12.15 13.48 17.61 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.1 24.5c0-1.64-.15-3.22-.42-4.74H24v8.98h12.42c-.54 2.9-2.18 5.36-4.64 7.02l7.18 5.58C43.08 37.46 46.1 31.4 46.1 24.5z"/>
        <path fill="#FBBC05" d="M10.36 28.12A14.6 14.6 0 0 1 9.5 24c0-1.42.24-2.8.66-4.12l-7.1-5.52A23.94 23.94 0 0 0 0 24c0 3.86.92 7.5 2.54 10.74l7.82-6.62z"/>
        <path fill="#34A853" d="M24 47c5.48 0 10.08-1.82 13.44-4.94l-7.18-5.58c-1.82 1.22-4.14 1.94-6.26 1.94-6.38 0-11.78-4.32-13.64-10.3l-7.82 6.62C6.98 41.52 14.82 47 24 47z"/>
        <path fill="none" d="M0 0h48v48H0z"/>
      </svg>
      Lanjutkan dengan Google
    </button>';
    }
    echo'
    <p class="footer-note mt-3 mb-2">Belum Punya Akun? 
        <strong><a href="./registrasi">Daftar</a></strong>
    </p>
    <p class="footer-note mt-0">Butuh bantuan? Hubungi 
        <strong><a href="https://wa.me/62'.$row_site['site_phone'].'">Admin sekolah</a></strong>
    </p>
  </div>
</div>
</main>';?>


<script>
  const roleConfig = {
    siswa:   { label: 'NISN',               placeholder: 'Masukkan NISN Anda',           hint: 'NISN',              icon: 'ti-id-badge-2' },
    pegawai: { label: 'Email Guru',  placeholder: 'Masukkan Email Anda',            hint: 'Email guru', icon: 'ti ti-mail' },
    wali:    { label: 'Email wali',   placeholder: 'Masukkan Email Anda',    hint: 'Email wali',  icon: 'ti ti-mail' }
  };

  function selectRole(btn) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const role = btn.dataset.role;
    const cfg = roleConfig[btn.dataset.role];
    document.getElementById('userIdLabel').textContent = cfg.label;
    document.getElementById('userId').placeholder = cfg.placeholder;
    document.getElementById('hintId').textContent = cfg.hint;
    document.getElementById('idIcon').className = 'ti ' + cfg.icon;

    document.getElementById('role').value = role;
  }

  function togglePass(btn) {
    const pw = document.getElementById('password');
    const icon = btn.querySelector('i');
    if (pw.type === 'password') {
      pw.type = 'text';
      icon.className = 'ti ti-eye-off';
    } else {
      pw.type = 'password';
      icon.className = 'ti ti-eye';
    }
  }
</script>

<?php 
}?>
