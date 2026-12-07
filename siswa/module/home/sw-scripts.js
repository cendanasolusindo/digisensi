
$(document).on('change', '.select-change', function(){
   Statistik();
});
    
Statistik();
function Statistik() {
    var bulan = $('.select-change').val();
    $.ajax({
        type: 'POST',
        url: './module/home/sw-proses.php?action=statistik',
        dataType: 'json',
        data: {bulan:bulan},
        success: function(response) {
            console.log('Response:', response);
            $('.result-hadir').html(response.jumlah_hadir);
            $('.result-telat').html(response.jumlah_telat);
            $('.result-izin').html(response.jumlah_izin);
            $('.result-e-kbm').html(response.jumlah_ekbm);
        }, error: function(response){
           console.log(response.responseText);
        }
    });
}

$(document).ready(function () {
    // cek apakah modal sudah pernah ditampilkan
    if (!localStorage.getItem("modalUlangTahunShown")) {
        $('#modalUlangTahun').modal('show');
    }
    // saat modal ditutup
    $('#modalUlangTahun').on('hidden.bs.modal', function () {
        localStorage.setItem("modalUlangTahunShown", "true");
    });

});