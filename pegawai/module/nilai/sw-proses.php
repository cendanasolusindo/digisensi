<?php if(empty($connection) AND !isset($_COOKIE['pegawai'])){
  echo'Not Found';
}else{
  require_once'../../../sw-library/sw-config.php';
  require_once'../../../sw-library/sw-function.php';
  require_once'../../oauth/user.php';

switch (@$_GET['action']){
case 'data-nilai':
$filterParts = [];
$tahun_ajaran  = isset($_GET['tahun_ajaran']) ? strip_tags($_GET['tahun_ajaran']) : '';
$semester      = isset($_GET['semester']) ? strip_tags($_GET['semester']) : '';
$filterParts[] = "nilai_siswa.semester='$semester' AND nilai_siswa.tahun_ajaran='$tahun_ajaran'";

if (!empty($_GET['kelas'])) {
    $kelas = htmlentities($_GET['kelas']??'0');
    $filterParts[] = "nilai_siswa.kelas='$kelas'";
}

if (!empty($_GET['siswa'])) {
    $siswa = htmlentities($_GET['siswa']??'0');
    $filterParts[] = "nilai_siswa.user_id='$siswa'";
}

$filter = 'WHERE ' . implode(' AND ', $filterParts);

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap
FROM nilai_siswa
LEFT JOIN user ON user.user_id = nilai_siswa.user_id
$filter AND nilai_siswa.pegawai_id='{$data_user['pegawai_id']}'
ORDER BY nilai_siswa.nilai_siswa_id DESC
LIMIT 10";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {
  while ($data_nilai = $result_nilai->fetch_assoc()) {
    $nilai_siswa_id = anti_injection($data_nilai['nilai_siswa_id']);

  echo'
  <div class="card border-0 mb-2">
      <div class="card-body">
          <div class="row">
            <div class="col align-self-center">
                <p class="text-secondary"><span class="badge badge-success">'.$data_nilai['nama_lengkap'].'</span> 
                  <span class="badge badge-info">'.strip_tags($data_nilai['kelas']??'-').'</span>
                  </p>
            </div> 
          </div>
          
          <div class="row align-items-center mt-1">
              <div class="col align-self-center">
                <span class="text-secondary">
                Nilai Tugas: '.$data_nilai['nilai_tugas'].'
                </span> 
                <p class="text-secondary">
                  Nilai Uts: '.($data_nilai['nilai_uts']??'-').'
                </p>
              </div>

              <div class="col align-self-center">
                <span class="text-secondary">
                Nilai Uas: '.$data_nilai['nilai_uas'].'
                </span> 
                <p class="text-secondary">
                  Nilai Akhir: '.($data_nilai['nilai_akhir']??'-').'
                </p>
              </div>

          
              <div class="col-auto align-self-center">
                <div class="dropdown dropleft">
                    <a href="javascript:;" class="btn btn-sm btn-link text-dark" data-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-width-50 ml-3">
                      <button class="dropdown-item small btn-update" data-id="'.convert("encrypt",$data_nilai['nilai_siswa_id']).'" type="button">Edit</button>
                      <button class="dropdown-item small btn-delete" data-id="'.convert("encrypt",$data_nilai['nilai_siswa_id']).'" type="button">Hapus</button>
                    </div>
                </div> 
              </div>

              <div class="col-12">
                <hr class="mt-2 mb-1">
                <p class="text-secondary">Predikat: '.strip_tags($data_nilai['predikat']??'-').' | '.($data_nilai['status_ketuntasan']).'
                </p>
              </div> 

          </div>
      </div>
  </div>';
}
  echo'
  <div class="text-center show_more_main'.$nilai_siswa_id.' mt-4">
      <button data-id="'.$nilai_siswa_id.'" class="btn btn-light rounded load-more">Show more</button>
  </div>';

}else{
  echo'<div class="alert alert-secondary mt-3">Saat ini, data nilai siswa belum tersedia atau masih kosong!</div>';
}

/** Moad More*/
break;
case 'data-nilai-load':

$filterParts = [];
$tahun_ajaran  = isset($_POST['tahun_ajaran']) ? strip_tags($_POST['tahun_ajaran']) : '';
$semester      = isset($_POST['semester']) ? strip_tags($_POST['semester']) : '';
$filterParts[] = "nilai_siswa.semester='$semester' AND nilai_siswa.tahun_ajaran='$tahun_ajaran'";


if (!empty($_POST['kelas'])) {
    $kelas = htmlentities($_POST['kelas']??'0');
    $filterParts[] = "nilai_siswa.kelas='$kelas'";
}

if (!empty($_POST['siswa'])) {
    $siswa = htmlentities($_POST['siswa']??'0');
    $filterParts[] = "nilai_siswa.user_id='$siswa'";
}

$filter = 'AND ' . implode(' AND ', $filterParts);

$id = anti_injection($_POST['id']);

$query_count    ="SELECT COUNT(nilai_siswa_id) AS total FROM nilai_siswa WHERE nilai_siswa_id < $id $filter AND pegawai_id='{$data_user['pegawai_id']}' ORDER BY nilai_siswa_id DESC";
$result_count   = $connection->query($query_count);
$data_count     = $result_count->fetch_assoc();
$totalRowCount  = $data_count['total'];

$showLimit = 15;
$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap
FROM nilai_siswa
LEFT JOIN user ON user.user_id = nilai_siswa.user_id
WHERE nilai_siswa.nilai_siswa_id < $id $filter AND nilai_siswa.pegawai_id='{$data_user['pegawai_id']}' 
ORDER BY nilai_siswa.nilai_siswa_id DESC LIMIT $showLimit";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {
  while ($data_nilai = $result_nilai->fetch_assoc()) {
    $nilai_siswa_id = anti_injection($data_nilai['nilai_siswa_id']);

  echo'
  <div class="card border-0 mb-2">
      <div class="card-body">
          <div class="row">
            <div class="col align-self-center">
                <p class="text-secondary"><span class="badge badge-success">'.$data_nilai['nama_lengkap'].'</span> 
                  <span class="badge badge-info">'.strip_tags($data_nilai['kelas']??'-').'</span>
                  </p>
            </div> 
          </div>
          
          <div class="row align-items-center mt-1">
              <div class="col align-self-center">
                <span class="text-secondary">
                Nilai Tugas: '.$data_nilai['nilai_tugas'].'
                </span> 
                <p class="text-secondary">
                  Nilai Uts: '.($data_nilai['nilai_uts']??'-').'
                </p>
              </div>

              <div class="col align-self-center">
                <span class="text-secondary">
                Nilai Uas: '.$data_nilai['nilai_uas'].'
                </span> 
                <p class="text-secondary">
                  Nilai Akhir: '.($data_nilai['nilai_akhir']??'-').'
                </p>
              </div>

          
              <div class="col-auto align-self-center">
                <div class="dropdown dropleft">
                    <a href="javascript:;" class="btn btn-sm btn-link text-dark" data-toggle="dropdown" aria-expanded="false">
                      <i class="fas fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-width-50 ml-3">
                      <button class="dropdown-item small btn-update" data-id="'.convert("encrypt",$data_nilai['nilai_siswa_id']).'" type="button">Edit</button>
                      <button class="dropdown-item small btn-delete" data-id="'.convert("encrypt",$data_nilai['nilai_siswa_id']).'" type="button">Hapus</button>
                    </div>
                </div> 
              </div>

              <div class="col-12">
                <hr class="mt-2 mb-1">
                <p class="text-secondary">Predikat: '.strip_tags($data_nilai['predikat']??'-').' | '.($data_nilai['status_ketuntasan']).'
                </p>
              </div> 

          </div>
      </div>
  </div>';
}

  if($totalRowCount > $showLimit){
    echo'
    <div class="text-center show_more_main'.$nilai_siswa_id.' mt-4">
        <button data-id="'.$nilai_siswa_id.'" class="btn btn-light rounded load-more">Show more</button>
    </div>';
  }

}else{
  echo'<div class="alert alert-secondary mt-3">Saat ini, data nilai siswa sudah tidak ada!</div>';
}


break;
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
    'id'               => 'ID',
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

// decode id jika pakai encrypt
$id = anti_injection($id);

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
  $deleted = "DELETE FROM nilai_siswa WHERE pegawai_id='{$data_user['pegawai_id']}' AND nilai_siswa_id='$id'";
  if($connection->query($deleted) === true) {
    echo'success';
  } else { 
    echo'Data tidak berhasil dihapus.!';
    die($connection->error.__LINE__);
  }
}

break;
  }
}