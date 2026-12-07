
function loading() {
    $('.btn-save').prop("disabled", true);
    // add spinner to button
    $('.btn-save').html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
    );
    window.setTimeout(function () {
        $('.btn-save').prop("disabled", false);
        $('.btn-save').html('Simpan');
    }, 2000);
}


$(".datepicker-filter").datepicker({
    format: 'dd-mm-yyyy',
    //startDate: new Date(),
    autoclose: true
});


$(".datepicker").datepicker({
    format: 'dd-mm-yyyy',
    startDate: new Date(),
    autoclose: true
});

function LoadDatanilai() {
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var tahun_ajaran = $('.tahun-ajaran').val();
    var semester = $('.semester-filter').val();
    $(".load-nilai").html('<div class="text-center"><div class="spinner-border" role="status"></div><p>Loading..</p></div>');

    $(".load-nilai").load("./module/nilai/sw-proses.php?action=data-nilai&kelas=" + kelas + "&siswa=" + siswa + "&tahun_ajaran=" + tahun_ajaran + "&semester=" + semester + "");
}
LoadDatanilai();

/** Pencarian */
$('.search').change(function () {
    LoadDatanilai();
})

/** Loadmore Data nilai */
$(document).on('click', '.load-more', function () {
    var id = $(this).attr("data-id");
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var tahun_ajaran = $('.tahun-ajaran').val();
    var semester = $('.semester-filter').val();
    $('.show_more').hide();
    $.ajax({
        type: 'POST',
        url: './module/nilai/sw-proses.php?action=data-nilai-load',
        data: { id: id,kelas:kelas, siswa:siswa,tahun_ajaran:tahun_ajaran, semester:semester },
        beforeSend: function () {
            $(".load-more").text("Loading...");
        },
        success: function (data) {
            $('.show_more_main' + id).remove();
            $('.postList').append(data);
            $(".load-more").text("Show more");
        }
    });
});



/** Print */
$('.btn-print').click(function (e) {
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var tahun_ajaran = $('.tahun-ajaran').val();
    var semester = $('.semester-filter').val();
    var url = "../wali-murid-print-nilai?tahun_ajaran=" + tahun_ajaran + "&semester=" + semester + "";
    window.open(url, '_blank');
});