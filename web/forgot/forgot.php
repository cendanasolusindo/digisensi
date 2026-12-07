<?php 
if ($mod ==''){
    header('location:../404');
    echo'kosong';
}else{
include_once './web/sw-header.php';
 echo'

<main class="flex-shrink-0 main has-footer s-widodo.com web-page">
    
   <div class="login-wrapper">
    <div class="login-card">

    <div class="school-logo">
      <img src="./sw-content/'.($row_site['site_logo']??'logo.jpg').'" class="img-responsive" height="25">
    </div>
   
    <p class="login-subtitle">Silakan pilih peran dan masuk ke akun Anda</p>

    <span class="role-label">Sebagai</span>
    <div class="role-group">
      <button class="role-btn active" data-role="siswa" onclick="selectRole(this)" type="button">
        <i class="ti ti-user-check" aria-hidden="true"></i>
        <span>Siswa</span>
      </button>

      <button class="role-btn" data-role="pegawai" onclick="selectRole(this)" type="button">
        <i class="ti ti-briefcase" aria-hidden="true"></i>
        <span>Pegawai</span>
      </button>

      <button class="role-btn" data-role="wali" onclick="selectRole(this)" type="button">
        <i class="ti ti-users" aria-hidden="true"></i>
        <span>Wali murid</span>
      </button>
    </div>

    <div class="hint-box" id="hintBox">
      <i class="ti ti-info-circle" aria-hidden="true"></i>
      Gunakan <strong id="hintId">NISN</strong> dan kata sandi yang diberikan oleh sekolah.
    </div>

    <form class="form-forgot" role="form" method="post" action="javascript:;" autocomplete="off">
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

        <a href="./" class="forgot-link">Masuk?</a>

        <button class="btn-login" type="submit">
            <i class="ti ti-key" style="font-size:15px; vertical-align:-2px; margin-right:6px" aria-hidden="true"></i>
            Lupa Password
        </button>
    </form>
    <p class="footer-note mt-3 mb-2">Sudah Punya Akun? 
        <strong><a href="./">Masuk</a></strong>
    </p>
    <p class="footer-note mt-0">Butuh bantuan? Hubungi 
        <strong><a href="https://wa.me/62'.$row_site['site_phone'].'">Admin sekolah</a></strong>
    </p>
  </div>
</div>
</main> ';
 
  include_once './web/sw-footer.php';
} ?>

<script>
  const roleConfig = {
    siswa:   { label: 'NISN',               placeholder: 'Masukkan NISN Anda',           hint: 'NISN',              icon: 'ti-id-badge-2' },
    pegawai: { label: 'Email Karyawan',  placeholder: 'Masukkan Email Anda',            hint: 'Email karyawan', icon: 'ti ti-mail' },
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