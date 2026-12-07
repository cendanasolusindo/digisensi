<?php session_start();
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}
else{
require_once'../../../sw-library/sw-config.php';
include('../../../sw-library/sw-function.php');
require_once'../../login/user.php';

switch (@$_GET['action']){
case 'dropdown-kelas':
if (!empty($_POST['kelas'])) {
  $kelas = anti_injection($_POST['kelas']);
  $query_siswa = "SELECT user_id,nama_lengkap FROM user WHERE kelas='$kelas'";
  $result_siswa = $connection->query($query_siswa);
  if($result_siswa->num_rows > 0) {
    while($data_siswa = $result_siswa->fetch_assoc()){
      if(isset($_POST['user'])){
        $selected = ($_POST['user'] == $data['user_id']) ? 'selected' : '';
      }else{
        $selected = '';
      }

      echo'<option value="'.$data_siswa['user_id'].'" '.$selected.'>'.strip_tags($data_siswa['nama_lengkap']).'</option>';
    }
  }else{
    echo'<option value="">Data tidak ditemukan</option>';
  }
}


/** Tambah baru*/
break;
case 'add':
$error = [];

$fields = [
    'kelas'            => 'Kelas',
    'user_id'          => 'Siswa',
    'mata_pelajaran'   => 'Mata Pelajaran',
    'semester'         => 'Semester',
    'tahun_ajaran'     => 'Tahun Ajaran',
    'nilai_tugas'      => 'Nilai Tugas',
    'nilai_uts'        => 'Nilai UTS',
    'nilai_uas'        => 'Nilai UAS'
];

  foreach ($fields as $key => $label) {
    if (empty($_POST[$key])) {
        $error[] = "$label tidak boleh kosong";
    } else {
      $$key = anti_injection($_POST[$key]); 
    }
  }

  // hitung nilai akhir
    $nilai_akhir = round(($nilai_tugas + $nilai_uts + $nilai_uas) / 3);

    // predikat
    if ($nilai_akhir >= 90) {
        $predikat = 'A';
    } elseif ($nilai_akhir >= 80) {
        $predikat = 'B';
    } elseif ($nilai_akhir >= 70) {
        $predikat = 'C';
    } elseif ($nilai_akhir >= 60) {
        $predikat = 'D';
    } else {
        $predikat = 'E';
    }

    // status ketuntasan
    $status_ketuntasan = ($nilai_akhir >= 75) ? 'Tuntas' : 'Tidak Tuntas';

  if (empty($error)){
      $cek = "SELECT * FROM nilai_siswa 
          WHERE user_id         = '$user_id'
          AND mata_pelajaran    = '$mata_pelajaran'
          AND tahun_ajaran      = '$tahun_ajaran'
          AND semester          = '$semester'";
      $result_cek = $connection->query($cek);
      if ($result_cek->num_rows > 0) {
         die('Data nilai siswa sudah tersedia!');
          exit;
      }
       $add = "INSERT INTO nilai_siswa (
            kelas,
            user_id,
            mata_pelajaran,
            semester,
            tahun_ajaran,
            nilai_tugas,
            nilai_uts,
            nilai_uas,
            nilai_akhir,
            predikat,
            status_ketuntasan,
            date,
            time
        ) VALUES (
            '$kelas',
            '$user_id',
            '$mata_pelajaran',
            '$semester',
            '$tahun_ajaran',
            '$nilai_tugas',
            '$nilai_uts',
            '$nilai_uas',
            '$nilai_akhir',
            '$predikat',
            '$status_ketuntasan',
            '$date',
            '$waktu_sekarang'
        )";

        if($connection->query($add) === false) { 
          echo'Sepertinya Sistem Kami sedang error!';
          die($connection->error.__LINE__); 
        } else{
          echo'success';
        }
  }else{       
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
  }



/** Get Update Data */
break;
case 'get-data-update':
if (isset($_POST['id'])) {
    $id = anti_injection(convert("decrypt", $_POST['id']));
    $query_pelanggaran = "SELECT * FROM nilai_siswa WHERE nilai_siswa_id='$id'";
    $result_pelanggaran = $connection->query($query_pelanggaran);
    if ($result_pelanggaran->num_rows > 0) {
        $data_nilai = $result_pelanggaran->fetch_assoc();
        echo json_encode($data_nilai);
    } else {
        echo 'Data tidak ditemukan';
    }
}

/** Update data */
break;
case 'update':

$error = [];

$fields = [
    'id'            => 'ID',
    'kelas'            => 'Kelas',
    'user_id'          => 'Siswa',
    'mata_pelajaran'   => 'Mata Pelajaran',
    'semester'         => 'Semester',
    'tahun_ajaran'     => 'Tahun Ajaran',
    'nilai_tugas'      => 'Nilai Tugas',
    'nilai_uts'        => 'Nilai UTS',
    'nilai_uas'        => 'Nilai UAS',
];

foreach ($fields as $key => $label) {
    if (empty($_POST[$key])) {
        $error[] = "$label tidak boleh kosong";
    } else {
        $$key = anti_injection($_POST[$key]);
    }
}

// hitung nilai akhir
$nilai_akhir = round(($nilai_tugas + $nilai_uts + $nilai_uas) / 3);

// predikat
if ($nilai_akhir >= 90) {
    $predikat = 'A';
} elseif ($nilai_akhir >= 80) {
    $predikat = 'B';
} elseif ($nilai_akhir >= 70) {
    $predikat = 'C';
} elseif ($nilai_akhir >= 60) {
    $predikat = 'D';
} else {
    $predikat = 'E';
}

// status ketuntasan
$status_ketuntasan = ($nilai_akhir >= 75) ? 'Tuntas' : 'Tidak Tuntas';

if (empty($error)) {

    $cek = "SELECT * FROM nilai_siswa WHERE nilai_siswa_id = '$id'";
    $result_cek = $connection->query($cek);
    if ($result_cek->num_rows == 0) {
        die('Data tidak ditemukan!');
        exit;
    }

    $update = "UPDATE nilai_siswa SET
        user_id          = '$user_id',
        mata_pelajaran   = '$mata_pelajaran',
        semester         = '$semester',
        tahun_ajaran     = '$tahun_ajaran',
        nilai_tugas      = '$nilai_tugas',
        nilai_uts        = '$nilai_uts',
        nilai_uas        = '$nilai_uas',
        nilai_akhir      = '$nilai_akhir',
        predikat         = '$predikat',
        status_ketuntasan= '$status_ketuntasan'
        WHERE nilai_siswa_id = '$id'";
    if ($connection->query($update) === false) {
        echo 'Sepertinya Sistem Kami sedang error!';
        die($connection->error . __LINE__);
    } else {
        echo 'success';
    }

} else {
    foreach ($error as $values) {
        echo "$values\n";
    }
}

/** Delete */
break;
case 'delete':
if(isset($_POST['id'])){
  $id       = anti_injection(convert("decrypt",$_POST['id']));
  $deleted = "DELETE FROM nilai_siswa WHERE nilai_siswa_id='$id'";
  if($connection->query($deleted) === true) {
    echo'success';
  } else { 
    echo'Data tidak berhasil dihapus.!';
    die($connection->error.__LINE__);
  }
}

break;
}
}?>