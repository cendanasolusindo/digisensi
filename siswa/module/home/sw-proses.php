<?php use PHPMailer\PHPMailer\PHPMailer;
      use PHPMailer\PHPMailer\Exception;
require_once'../../../sw-library/sw-config.php';
require_once'../../../sw-library/sw-function.php';
require_once'../../oauth/user.php';

$expired_cookie = time() + 60 * 60 * 24 * 30;
$iB 			       = getBrowser();
$browser 		     = $iB['name'].' '.$iB['version'];

switch (@$_GET['action']){
case'notifikasi':
  $error = array();
  if (empty($_POST['id'])) {
    $error[] = 'Nama tidak boleh kosong';
  } else {
    $id = anti_injection($_POST['id']);
  }
  if (empty($error)) {
  $update="UPDATE notifikasi SET status='Y' WHERE notifikasi_id='$id' AND user_id='$data_user[user_id]'"; 
    if($connection->query($update) === false) { 
        die($connection->error.__LINE__); 
        echo'Data tidak berhasil disimpan!';
    } else{
        echo'success';
    }
  }else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }



break;
case'statistik':
$bulan = !empty($_POST['bulan']) ? htmlentities($_POST['bulan']) : $mont;

$filter ="user_id='$data_user[user_id]' AND MONTH(tanggal) ='$bulan' AND year(tanggal) = '$year'";
function countAbsen($connection, $filter, $kolom, $nilai) {
    $query = "SELECT COUNT(*) as jumlah FROM absen WHERE $filter AND $kolom = '$nilai'";
    $result = $connection->query($query);
    $data = $result->fetch_assoc();
    return (int) ($data['jumlah'] ?? 0);
}

function countEkbm($connection, $filter) {
    $query = "SELECT COUNT(*) as jumlah FROM absen_ekbm WHERE $filter";
    $result = $connection->query($query);
    $data = $result->fetch_assoc();
    return (int) ($data['jumlah'] ?? 0);
}

// Memanggil fungsi
$jumlah_hadir    = countAbsen($connection, $filter, 'kehadiran', 'Hadir');
$jumlah_telat    = countAbsen($connection, $filter, 'status_masuk', 'Telat');
$jumlah_izin     = countAbsen($connection, $filter, 'kehadiran', 'Izin');
$jumlah_ekbm     = countEkbm($connection, $filter);

$response = [
    'jumlah_hadir' => $jumlah_hadir,
    'jumlah_telat' => $jumlah_telat,
    'jumlah_izin'  => $jumlah_izin,
    'jumlah_ekbm'  => $jumlah_ekbm
];
echo json_encode($response);

break;
}