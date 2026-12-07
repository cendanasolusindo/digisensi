<?php if(empty($connection) AND !isset($_COOKIE['wali_murid'])){
  echo'Not Found';
}else{
  require_once'../../../sw-library/sw-config.php';
  require_once'../../../sw-library/sw-function.php';
  require_once'../../oauth/user.php';

$data_siswa = getSiswa($connection, $data_user['nisn']);
$user_id    = ($data_siswa['user_id']??'0');

switch (@$_GET['action']){
case 'data-nilai':
$filterParts = [];
$tahun_ajaran  = isset($_GET['tahun_ajaran']) ? strip_tags($_GET['tahun_ajaran']) : '';
$semester      = isset($_GET['semester']) ? strip_tags($_GET['semester']) : '';
$filterParts[] = "nilai_siswa.semester='$semester' AND nilai_siswa.tahun_ajaran='$tahun_ajaran'";


$filter = 'WHERE ' . implode(' AND ', $filterParts);

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap
FROM nilai_siswa
LEFT JOIN user ON user.user_id = nilai_siswa.user_id
$filter AND nilai_siswa.user_id='{$data_siswa['user_id']}'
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

$filter = 'AND ' . implode(' AND ', $filterParts);

$id = anti_injection($_POST['id']);

$query_count    ="SELECT COUNT(nilai_siswa_id) AS total FROM nilai_siswa WHERE nilai_siswa_id < $id $filter AND user_id='{$data_siswa['user_id']}' ORDER BY nilai_siswa_id DESC";
$result_count   = $connection->query($query_count);
$data_count     = $result_count->fetch_assoc();
$totalRowCount  = $data_count['total'];

$showLimit = 15;
$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap
FROM nilai_siswa
LEFT JOIN user ON user.user_id = nilai_siswa.user_id
WHERE nilai_siswa.nilai_siswa_id < $id $filter AND nilai_siswa.user_id='{$data_siswa['user_id']}' 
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
  }
}