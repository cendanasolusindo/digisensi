
/** Tambah User/Pegawai */
$('.password').keypress(function( e ) {
    if(e.which === 32) 
    return false;
});


$(".toggle-password").click(function() {
    $(this).toggleClass("fa-eye fa-eye-slash");
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
});


