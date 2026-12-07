<?php if(empty($connection)){
    header('location:../404');
}else{
echo'
<main class="flex-shrink-0 main has-footer s-widodo.com web-page pt-4 pb-3">
    <div class="login-wrapper">
        <div class="login-card">

        <div class="school-logo">
            <img src="./sw-content/'.($row_site['site_logo']??'logo.jpg').'" class="img-responsive" height="25">
        </div>
    
        <p class="login-subtitle">Silakan pilih peran dan masuk ke akun Anda</p>

        <span class="role-label">Daftar sebagai</span>
        <div class="role-group">
        <button class="role-btn active" data-role="siswa" onclick="selectRole(this)" type="button">
            <i class="ti ti-user-check" aria-hidden="true"></i>
            <span>Siswa</span>
        </button>

        <button class="role-btn" data-role="wali" onclick="selectRole(this)" type="button">
            <i class="ti ti-users" aria-hidden="true"></i>
            <span>Wali murid</span>
        </button>
        </div>

        <div class="hint-box" id="hintBox">
        <i class="ti ti-info-circle" aria-hidden="true"></i>
            Selamat datang! Anda mendaftar sebagai <strong id="hintId">Siswa</strong>. Silakan lengkapi formulir di bawah ini untuk melanjutkan proses pendaftaran.
        </div>

        <input type="hidden" class="role" id="role" name="role" value="siswa" readonly required>
        <div class="load-form"></div>
        <p class="footer-note mt-3 mb-2">Sudah Punya Akun? 
            <strong><a href="./">Masuk</a></strong>
        </p>
        <p class="footer-note mt-0">Butuh bantuan? Hubungi 
            <strong><a href="https://wa.me/62'.$row_site['site_phone'].'">Admin sekolah</a></strong>
        </p>
    </div>
    </div>
</main>';
}?>
