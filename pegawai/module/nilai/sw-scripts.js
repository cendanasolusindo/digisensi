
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


/** Dropdown */
$(".kelas").change(function () {
    var kelas = $(this).val();
    $.ajax({
        type: 'POST',
        url: './module/nilai/sw-proses.php?action=dropdown-kelas',
        data: { kelas: kelas },
        cache: false,
        success: function (data) {
            $(".siswa").html(data);
        }
    });
});


$(document).on('click', '.btn-add', function () {
    $('.modal-add').modal('show');
    $('.modal-title').html('Tambah nilai siswa');
    $(".form-add").trigger("reset");
});

$(".form-add").validate({
    // Specify validation rules
    rules: {
        field: {
            required: true
        },
    },

    // Specify validation error messages
    messages: {
        field: {
            required: "Silahkan masukkan data sesuai inputan",
        },

    },
    // in the "action" attribute of the form when valid
    submitHandler: submitForm_Add
});

/* handle form submit */
function submitForm_Add() {
    var id = $('.id').val();
    if (id == '') {
        var action = './module/nilai/sw-proses.php?action=add';
    } else {
        var action = './module/nilai/sw-proses.php?action=update'
    }
    $.ajax({
        type: 'POST',
        url: action,
        data: new FormData($(".form-add")[0]),
        processData: false,
        contentType: false,
        cache: false,
        beforeSend: function () {
            loading();
        },
        success: function (data) {
            if (data == 'success') {
                swal({ title: 'Berhasil!', text: 'Data Nilai Siswa berhasil disimpan!', icon: 'success', timer: 2500, });
                $(".form-add").trigger("reset");
                $('.modal-add').modal('hide');
                LoadDatanilai();
            } else {
                swal({ title: 'Oops!', text: data, icon: 'error' });
            }
        }
    });
    return false;
}


/** Update */
$(document).on('click', '.btn-update', function () {
    var id = $(this).attr('data-id');
    $('.modal-add').modal('show');
    $('.modal-title').html('Ubah nilai siswa');

    $.ajax({
        type: 'POST',
        url: './module/nilai/sw-proses.php?action=get-data-update',
        data: { id: id },
        dataType: 'json',
        success: function (response) {
            $('.id').val(response.nilai_siswa_id);
            $('.user_id').val(response.user_id);
            $('.mata_pelajaran').val(response.mata_pelajaran);
            $('.semester').val(response.semester);
            $('.tahun_ajaran').val(response.tahun_ajaran);

            $('.nilai_tugas').val(response.nilai_tugas);
            $('.nilai_uts').val(response.nilai_uts);
            $('.nilai_uas').val(response.nilai_uas);
            $('.nilai_akhir').val(response.nilai_akhir);

            $(".kelas option").each(function () {
                if ($(this).val() === response.kelas) {
                    $(this).prop('selected', true);
                }
            });


            /** Dropdown kelas */
            $.ajax({
                type: 'POST',
                url: './module/nilai/sw-proses.php?action=dropdown-kelas',
                data: { kelas: response.kelas, user: response.user_id },
                cache: false,
                success: function (data) {
                    $(".siswa").html(data);
                }
            });

        },
        error: function (response) {
            console.log(response.responseText);
        }
    });
});


$(document).on('click', '.btn-close', function () {
    $('.modal-add').modal('hide');
    $(".form-add").trigger("reset");
});



/** Delete nilai */
$(document).on('click', '.btn-delete', function () {
    var id = $(this).attr("data-id");
    swal({
        text: "Anda yakin ingin menghapus data ini?",
        icon: "warning",
        buttons: {
            cancel: true,
            confirm: true,
        },
        value: "yes",
    })

        .then((value) => {
            if (value) {
                loading();
                $.ajax({
                    url: './module/nilai/sw-proses.php?action=delete',
                    type: 'POST',
                    data: { id: id },
                    success: function (data) {
                        if (data == 'success') {
                            swal({ title: 'Berhasil!', text: 'Data berhasil dihapus!', icon: 'success', timer: 2500, });
                            LoadDatanilai();
                        } else {
                            swal({ title: 'Gagal!', text: data, icon: 'error', timer: 2500, });

                        }
                    }
                });
            } else {
                return false;
            }
        });
});


/** Print */
$('.btn-print').click(function (e) {
    var kelas = $('.kelas').val();
    var siswa = $('.siswa').val();
    var tahun_ajaran = $('.tahun-ajaran').val();
    var semester = $('.semester-filter').val();
    var url = "../pegawai-print-nilai?kelas=" + kelas + "&siswa=" + siswa + "&tahun_ajaran=" + tahun_ajaran + "&semester=" + semester + "";
    window.open(url, '_blank');
});