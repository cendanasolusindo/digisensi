
function loading(){
    $('.btn-save').prop("disabled", true);
      // add spinner to button
      $('.btn-save').html(
        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...'
      );
     window.setTimeout(function () {
      $('.btn-save').prop("disabled", false);
      $('.btn-save').html('<i class="far fa-save"></i> Simpan'
      );
    }, 2000);
}

$('.timepicker').timepicker({
    showInputs: false,
    showMeridian: false,
    use24hours: true,
    format :'HH:mm'
})


/** Dropdown */
$(".kelas").change(function () {
    var kelas = $(this).val();
    $.ajax({
        type: 'POST',
        url: './sw-mod/nilai-siswa/sw-proses.php?action=dropdown-kelas',
        data: { kelas: kelas },
        cache: false,
        success: function (data) {
            $(".siswa").html(data);
        }
    });
});


loadData();
function loadData(){
    var table;
    var modifikasi = $('.modifikasi').html();
    var hapus   = $('.hapus').html();
    var kelas   = $('.kelas').val();
    var siswa   = $('.siswa').val();
    var mata_pelajaran  = $('.mata_pelajaran').val();
    var tahun_ajaran  = $('.tahun_ajaran').val();
    var semester        = $('.semester').val();
    $(document).ready(function() {
        //datatables
        table = $('.datatable').DataTable({
            "scrollY": false,
            "scrollX": false,
            "processing": true, 
            "serverSide": false, 
            "bAutoWidth": true,
            "bSort": true,
            "bStateSave": true,
            "bDestroy" : true,
            "paging": true,
            "ssSorting" : [[0, 'desc']],
            "iDisplayLength": 15,
           // "order": [[1, 'desc']],
            
            "aLengthMenu": [
                [25, 30, 50, -1],
                [15, 30, 50, "All"]
            ],
            language: {
              paginate: {
                previous: "<i class='fas fa-angle-left'>",
                next: "<i class='fas fa-angle-right'>"
              }
            },
            "ajax": {
                "url": "./sw-mod/nilai-siswa/sw-datatable.php",
                "type": "POST",
                "data": {
                    modifikasi:modifikasi,
                    hapus:hapus,
                    kelas:kelas,
                    siswa:siswa,
                    mata_pelajaran:mata_pelajaran,
                    tahun_ajaran:tahun_ajaran,
                    semester:semester,
                 },
            },

            fixedColumns: {
                leftColumns: 3,
            },
            
            "columnDefs": [{ 
                "targets": [ 0 ], 
                "orderable": false, 
            },],
        });
    });
}

$(".mata_pelajaran, .tahun_ajaran, .semester, .kelas, .siswa").change(function(){
 loadData();
});

$(document).on('click', '.btn-reset', function(){
    $(".form-add").trigger("reset");
    $('.id').val('');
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
        var data = $(".form-add").serialize();
        var id = $('.id').val();
        if (id == '') {
            var action = './sw-mod/nilai-siswa/sw-proses.php?action=add';
        } else {
            var action = './sw-mod/nilai-siswa/sw-proses.php?action=update'
        }
        $.ajax({    
            type : 'POST',
            url  : action,
            data : data,
            cache: false,
            async: false,
            beforeSend: function() { 
                loading();
            },
            success: function (data) {
                if (data == 'success') {
                    swal({title: 'Berhasil!', text: 'Data berhasil disimpan!', icon: 'success', timer: 2500,});
                    $(".form-add").trigger("reset");
                    $('.id').val('');
                    loadData();
                } else {
                    swal({title: 'Oops!', text: data, icon: 'error', timer: 2500,});
                }
            }
        });
            return false; 
    }


/** Update */
$(document).on('click', '.btn-update', function () {
    var id = $(this).attr('data-id');
    $.ajax({
        type: 'POST',
        url: './sw-mod/nilai-siswa/sw-proses.php?action=get-data-update',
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
                url: './sw-mod/nilai-siswa/sw-proses.php?action=dropdown-kelas',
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


$(document).on('click', '.btn-delete', function(){ 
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
        if(value) {
            loading();
            $.ajax({  
                 url:'./sw-mod/nilai-siswa/sw-proses.php?action=delete',
                 type:'POST',    
                 data:{id:id},  
                success:function(data){ 
                    if (data == 'success') {
                        swal({title: 'Berhasil!', text: 'Data berhasil dihapus!', icon: 'success', timer: 2500,});
                        loadData();
                        $('.id').val('');
                    } else {
                        swal({title: 'Gagal!', text: data, icon: 'error', timer:2500,});
                        
                    }
                 }  
            });  
       } else{  
        return false;
        }  
    });
}); 


$(document).on('click', '.btn-download', function () {
    var tipe = $(this).attr("data");
    var kelas           = $('.kelas').val();
    var siswa           = $('.siswa').val();
    var mata_pelajaran  = $('.mata_pelajaran').val();
    var tahun_ajaran    = $('.tahun_ajaran').val();
    var semester        = $('.semester').val();

    var url = "./sw-mod/nilai-siswa/sw-print.php?action="+tipe+
        "&kelas=" + kelas +
        "&siswa=" + siswa +
        "&mata_pelajaran=" + mata_pelajaran +
        "&tahun_ajaran=" + tahun_ajaran +
        "&semester=" + semester;

    window.open(url, '_blank');

});