
$('.password').keypress(function( e ) {
    if(e.which === 32) 
    return false;
});

function loading(){
    $('.btn-reg').prop("disabled", true);
      // add spinner to button
      $('.btn-reg').html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
      );
     window.setTimeout(function () {
      $('.btn-reg').prop("disabled", false);
      $('.btn-reg').html('Mendaftar');
    }, 2000);
}

$(document).on('change', '#showPassword', function () {
    const passwordField = $('#password');
    if ($(this).is(':checked')) {
        passwordField.attr('type', 'text');  // Menampilkan password
    } else {
        passwordField.attr('type', 'password');  // Menyembunyikan password
    }
});



const roleConfig = {
    siswa:   { label: 'NISN',               placeholder: 'Masukkan NISN Anda',           hint: 'NISN',              icon: 'ti-id-badge-2' },
    pegawai: { label: 'Email Karyawan',  placeholder: 'Masukkan Email Anda',            hint: 'Pegawai/Guru', icon: 'ti ti-mail' },
    wali:    { label: 'Email wali',   placeholder: 'Masukkan Email Anda',    hint: 'Wali Murid',  icon: 'ti ti-mail' }
  };

  function selectRole(btn) {
    document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const role = btn.dataset.role;
    const cfg = roleConfig[btn.dataset.role];
    document.getElementById('hintId').textContent = cfg.hint;
    document.getElementById('role').value = role;
     // Load form berdasarkan role
    $(".load-form").load(
        "./web/registrasi/sw-proses.php?action=form&role=" + role,
        function () {
            $(this).hide().fadeIn(1000);
        }
    );
  }

$(document).ready(function() {
    selectRole(document.querySelector('.role-btn.active'));
});


$(".load-form").on("submit", ".form-siswa", function(e) {
        e.preventDefault();
        $.ajax({
          url:"./web/registrasi/sw-proses.php?action=add-siswa",
          type: "POST",
          data: new FormData(this),
          processData: false,
          contentType: false,
          cache: false,
          async: false,
          beforeSend: function() { 
              loading();
          },
          success: function (data) {
              if (data == 'success') {
                  swal({title: 'Berhasil!', text: 'Pendaftaran Akun berhasil disimpan!', icon: 'success', timer: 2500,});
                  loadSetting(1);
                  $(".form-siswa").trigger("reset");
              } else {
                  swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
              }
          },
        });
});


$(".load-form").on("submit", ".form-pegawai", function(e) {
        e.preventDefault();
        $.ajax({
          url:"./web/registrasi/sw-proses.php?action=add-pegawai",
          type: "POST",
          data: new FormData(this),
          processData: false,
          contentType: false,
          cache: false,
          async: false,
          beforeSend: function() { 
              loading();
          },
          success: function (data) {
              if (data == 'success') {
                  swal({title: 'Berhasil!', text: 'Pendaftaran Akun berhasil disimpan!', icon: 'success', timer: 2500,});
                  loadSetting(2);
                  $(".form-pegawai").trigger("reset");
              } else {
                  swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
              }
          },
        });
});


$(".load-form").on("submit", ".form-walimurid", function(e) {
        e.preventDefault();
        $.ajax({
          url:"./web/registrasi/sw-proses.php?action=add-walimurid",
          type: "POST",
          data: new FormData(this),
          processData: false,
          contentType: false,
          cache: false,
          async: false,
          beforeSend: function() { 
              loading();
          },
          success: function (data) {
              if (data == 'success') {
                  swal({title: 'Berhasil!', text: 'Pendaftaran Akun berhasil disimpan!', icon: 'success', timer: 2500,});
                  loadSetting(3);
                  $(".form-walimurid").trigger("reset");
              } else {
                  swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
              }
          },
        });
});



