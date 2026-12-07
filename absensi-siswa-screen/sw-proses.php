<?PHP require_once'../sw-library/sw-config.php';
require_once'../sw-library/sw-function.php';

$data_jam = getJam($connection, $hari_ini, 'Siswa');

switch (@$_GET['action']){
case 'absen':
 $error = [];
  $data_post = [
      'qrcode' => 'Qrcode',
      'latitude' => 'Latitude',
  ];

  // Validasi input
  foreach ($data_post as $key => $value) {
      if (!isset($_POST[$key]) || ($_POST[$key] === '' && $_POST[$key] !== '0')) {
          $error[] = ucfirst($key) . ' tidak boleh kosong';
      } else {
          $$key = htmlentities(strip_tags($_POST[$key]));
      }
  }


  if($row_site['tipe_absen_layar'] =='qrcode'){
    $filter ="WHERE user.nisn='".htmlspecialchars($qrcode, ENT_QUOTES, 'UTF-8')."' LIMIT 1";

  }elseif($row_site['tipe_absen_layar'] =='rfid'){
    $filter ="WHERE user.rfid='".htmlspecialchars($qrcode, ENT_QUOTES, 'UTF-8')."' LIMIT 1";
  }

if (empty($error)){
  $query_user ="SELECT user.user_id,user.telp,user.nama_lengkap,lokasi.*
    FROM user LEFT JOIN lokasi ON user.lokasi = lokasi.lokasi_id $filter";
  $result_user = $connection->query($query_user);
  if ($result_user->num_rows > 0){
      $data_user = $result_user->fetch_assoc();
      $penerima   = $data_user['telp'];
      $user_id    = $data_user['user_id'];

      if (!$data_jam) {
          die('Jam Abensi tidak ditemukan!');
          break;
      }else{
          $status_in = ($time_sekarang <= $data_jam['jam_telat']) ? 'Tepat Waktu' : 'Telat';
          $status_out = ($time_sekarang < $data_jam['jam_pulang']) ? 'Pulang Cepat' : 'Tepat Waktu';

          // Hitung waktu absen masuk (60 menit sebelum jam mulai)
          $absen_masuk     = strtotime(''.$data_jam['jam_masuk'].' - 60 minute');
          $absen_masuk     = date('H:i:s', $absen_masuk);

          // Hitung waktu absen pulang (60 menit setelah jam selesai)
          $absen_pulang = strtotime(''.$data_jam['jam_pulang'].' -60 minute');
          $absen_pulang = date('H:i:s', $absen_pulang);
            
          if ($time_sekarang >= $absen_masuk && $time_sekarang <= $absen_pulang) {
  
              // Tambahkan Notifikasi dan Proses Absen Masuk
              if ($row_site['whatsapp_active'] == 'Y') {
                $pesan = str_replace(
                    ['{{nama}}', '{{lokasi_sekolah}}', '{{tanggal}}', '{{tipe}}', '{{jam_sekolah}}', '{{jam_absen}}', '{{status}}', '{{lokasi}}'],
                    [
                        $data_user['nama_lengkap'],
                        $data_user['lokasi_nama'],
                        tanggal_ind($date),
                        'MASUK',
                        ''.$data_jam['jam_masuk'].' - '.$data_jam['jam_pulang'],
                        $time_absen,
                        $status_in,
                        'https://www.google.com/maps/place/' . $latitude
                    ],
                    $row_site['whatsapp_template']
                );

                if($whatsapp_tipe =='POST'){
                  $isipesan = $pesan;
                }else{
                  $pesan = str_replace(["\r\n", "\n"], "%0A", $pesan);
                  $isipesan = str_replace(" ", "%20", $pesan);
                }
              }

              // Proses Absen Masuk
              $query_absensi = "SELECT absen_id,absen_in FROM absen WHERE tanggal='$date' AND user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' LIMIT 1";
              $result_absensi = $connection->query($query_absensi);
              if ($result_absensi->num_rows == 0) {
                  $add_absen = "INSERT INTO absen (
                        user_id,
                        tanggal, 
                        lokasi_id,
                        jam_masuk, 
                        jam_toleransi, 
                        jam_pulang, 
                        absen_in, 
                        status_masuk,
                        map_in,
                        kehadiran,
                        radius) VALUES (
                        '{$data_user['user_id']}',
                        '$date',
                        '{$data_user['lokasi_id']}',
                        '{$data_jam['jam_masuk']}',
                        '{$data_jam['jam_telat']}',
                        '{$data_jam['jam_pulang']}',
                        '$time_absen',
                        '$status_in',
                        '$latitude',
                        'Hadir',
                        '0')";
                  if ($connection->query($add_absen) === false) {
                      echo 'Sepertinya Sistem Kami sedang error!';
                      die($connection->error . __LINE__);
                  } else {
                      echo "success/Terima kasih, {$data_user['nama_lengkap']},\nAbsensi Masuk telah berhasil tercatat pada tanggal " . tanggal_ind($date) . " pukul " . $time_sekarang . "!";
                      if($row_site['whatsapp_active'] =='Y'){
                        if($whatsapp_tipe =='POST'){
                          KirimWa($penerima,$isipesan,$whatsapp_domain,$whatsapp_token,$secret_key);
                        }else{
                          KirimWa($whatsapp_sender,$penerima,$isipesan,$whatsapp_domain,$whatsapp_token);
                        }
                      }
                  }
              }else{
                  echo 'Anda sudah absen masuk hari ini!';
              }


          }    // Tambah Absen pulang
          elseif ($time_sekarang >= $absen_pulang) {  
              // Tambahkan Notifikasi dan Proses Absen Masuk
              if ($row_site['whatsapp_active'] == 'Y') {
                $pesan = str_replace(
                    ['{{nama}}', '{{lokasi_sekolah}}', '{{tanggal}}', '{{tipe}}', '{{jam_sekolah}}', '{{jam_absen}}', '{{status}}', '{{lokasi}}'],
                    [
                        $data_user['nama_lengkap'],
                        $data_user['lokasi_nama'],
                        tanggal_ind($date),
                        'PULANG',
                        ''.$data_jam['jam_masuk'].' - '.$data_jam['jam_pulang'],
                        $time_absen,
                        $status_out,
                        'https://www.google.com/maps/place/' . $latitude
                    ],
                    $row_site['whatsapp_template']
                );

                if($whatsapp_tipe =='POST'){
                  $isipesan = $pesan;
                }else{
                  $pesan = str_replace(["\r\n", "\n"], "%0A", $pesan);
                  $isipesan = str_replace(" ", "%20", $pesan);
                }
              }

              $query_absensi = "SELECT absen_id,absen_in,absen_out FROM absen WHERE tanggal='$date' AND user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' LIMIT 1";
              $result_absensi = $connection->query($query_absensi);
              if ($result_absensi->num_rows > 0) {
              $data_absen = $result_absensi->fetch_assoc();

                  $update ="UPDATE absen SET absen_out='$time_absen',
                        status_pulang='$status_out',
                        map_out='$latitude',
                        radius_out='0'
                        WHERE tanggal='$date' AND 
                        user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' 
                        AND absen_id='$data_absen[absen_id]'";
                  
                  if ($connection->query($update) === false) {
                      echo 'Sepertinya Sistem Kami sedang error!';
                      die($connection->error . __LINE__);
                  } else {
                      echo "success/Terima kasih, {$data_user['nama_lengkap']},\nAbsensi Pulang telah berhasil tercatat pada tanggal " . tanggal_ind($date) . " pukul " . $time_sekarang . ".";
      
                      if($row_site['whatsapp_active'] =='Y'){
                        if($whatsapp_tipe =='POST'){
                          KirimWa($penerima,$isipesan,$whatsapp_domain,$whatsapp_token,$secret_key);
                        }else{
                          KirimWa($whatsapp_sender,$penerima,$isipesan,$whatsapp_domain,$whatsapp_token);
                        }
                      }
                  }
            
            }else{
                /** Notifikasi belum ada data absen masuk */
                echo'Data Absensi Anda tidak ditemukan, Silahkan absen masuk terlebih dahulu, Absen aktif mulai jam '.$absen_masuk.'';
            }

          } else {
              echo'Waktu absen tidak valid!';
          }

      }

  } else {
      echo'Data pengguna tidak ditemukan!';
  }
}else{           
  echo implode("\n", $error);
}


break;
case 'absen-webcame':
 $error = [];
  $data_post = [
      'qrcode' => 'Qrcode',
      'latitude' => 'Latitude',
  ];

  // Validasi input
  foreach ($data_post as $key => $value) {
      if (!isset($_POST[$key]) || ($_POST[$key] === '' && $_POST[$key] !== '0')) {
          $error[] = ucfirst($key) . ' tidak boleh kosong';
      } else {
          $$key = htmlentities(strip_tags($_POST[$key]));
      }
  }

  

if (empty($error)){
  $query_user ="SELECT user.user_id,user.telp,user.nama_lengkap,lokasi.*
    FROM user LEFT JOIN lokasi ON user.lokasi = lokasi.lokasi_id WHERE user.nisn='".htmlspecialchars($qrcode, ENT_QUOTES, 'UTF-8')."' LIMIT 1";
  $result_user = $connection->query($query_user);
  if ($result_user->num_rows > 0){
      $data_user = $result_user->fetch_assoc();
      $penerima   = $data_user['telp'];
      $user_id    = $data_user['user_id'];

      if (!$data_jam) {
          die('Jam Abensi tidak ditemukan!');
          break;
      }else{
          $status_in = ($time_sekarang <= $data_jam['jam_telat']) ? 'Tepat Waktu' : 'Telat';
          $status_out = ($time_sekarang < $data_jam['jam_pulang']) ? 'Pulang Cepat' : 'Tepat Waktu';

          // Hitung waktu absen masuk (60 menit sebelum jam mulai)
          $absen_masuk     = strtotime(''.$data_jam['jam_masuk'].' - 60 minute');
          $absen_masuk     = date('H:i:s', $absen_masuk);

          // Hitung waktu absen pulang (60 menit setelah jam selesai)
          $absen_pulang = strtotime(''.$data_jam['jam_pulang'].' -60 minute');
          $absen_pulang = date('H:i:s', $absen_pulang);
            
          if ($time_sekarang >= $absen_masuk && $time_sekarang <= $absen_pulang) {
  

              // Tambahkan Notifikasi dan Proses Absen Masuk
              if ($row_site['whatsapp_active'] == 'Y') {
                $pesan = str_replace(
                    ['{{nama}}', '{{tanggal}}', '{{tipe}}', '{{jam_sekolah}}', '{{jam_absen}}', '{{status}}', '{{lokasi}}'],
                    [
                        $data_user['nama_lengkap'],
                        tanggal_ind($date),
                        'MASUK',
                        ''.$data_jam['jam_masuk'].' - '.$data_jam['jam_pulang'],
                        $time_absen,
                        $status_in,
                        'https://www.google.com/maps/place/' . $latitude
                    ],
                    $row_site['whatsapp_template']
                );

                if($whatsapp_tipe =='POST'){
                  $isipesan = $pesan;
                }else{
                  $pesan = str_replace(["\r\n", "\n"], "%0A", $pesan);
                  $isipesan = str_replace(" ", "%20", $pesan);
                }
              }

              // Proses Absen Masuk
              $query_absensi = "SELECT absen_id,absen_in FROM absen WHERE tanggal='$date' AND user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' LIMIT 1";
              $result_absensi = $connection->query($query_absensi);
              if ($result_absensi->num_rows == 0) {
                  $add_absen = "INSERT INTO absen (
                        user_id,
                        tanggal, 
                        lokasi_id,
                        jam_masuk, 
                        jam_toleransi, 
                        jam_pulang, 
                        absen_in, 
                        status_masuk,
                        map_in,
                        kehadiran,
                        radius) VALUES (
                        '{$data_user['user_id']}',
                        '$date',
                        '{$data_user['lokasi_id']}',
                        '{$data_jam['jam_masuk']}',
                        '{$data_jam['jam_telat']}',
                        '{$data_jam['jam_pulang']}',
                        '$time_absen',
                        '$status_in',
                        '$latitude',
                        'Hadir',
                        '0')";
                  if ($connection->query($add_absen) === false) {
                      echo 'Sepertinya Sistem Kami sedang error!';
                      die($connection->error . __LINE__);
                  } else {
                      echo "success/Terima kasih, {$data_user['nama_lengkap']},\nAbsensi Masuk telah berhasil tercatat pada tanggal " . tanggal_ind($date) . " pukul " . $time_sekarang . "!";
   
                      if($row_site['whatsapp_active'] =='Y'){
                        if($whatsapp_tipe =='POST'){
                          KirimWa($penerima,$isipesan,$whatsapp_domain,$whatsapp_token,$secret_key);
                        }else{
                          KirimWa($whatsapp_sender,$penerima,$isipesan,$whatsapp_domain,$whatsapp_token);
                        }
                      }
                  }
              }else{
                  echo 'Anda sudah absen masuk hari ini!';
              }


          }    // Tambah Absen pulang
          elseif ($time_sekarang >= $absen_pulang) {  

              // Tambahkan Notifikasi dan Proses Absen Masuk
              if ($row_site['whatsapp_active'] == 'Y') {
                $pesan = str_replace(
                    ['{{nama}}', '{{tanggal}}', '{{tipe}}', '{{jam_sekolah}}', '{{jam_absen}}', '{{status}}', '{{lokasi}}'],
                    [
                        $data_user['nama_lengkap'],
                        tanggal_ind($date),
                        'PULANG',
                        ''.$data_jam['jam_masuk'].' - '.$data_jam['jam_pulang'],
                        $time_absen,
                        $status_out,
                        'https://www.google.com/maps/place/' . $latitude
                    ],
                    $row_site['whatsapp_template']
                );

                if($whatsapp_tipe =='POST'){
                  $isipesan = $pesan;
                }else{
                  $pesan = str_replace(["\r\n", "\n"], "%0A", $pesan);
                  $isipesan = str_replace(" ", "%20", $pesan);
                }
              }

              $query_absensi = "SELECT absen_id,absen_in,absen_out FROM absen WHERE tanggal='$date' AND user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' LIMIT 1";
              $result_absensi = $connection->query($query_absensi);
              if ($result_absensi->num_rows > 0) {
              $data_absen = $result_absensi->fetch_assoc();
      
                  $update ="UPDATE absen SET absen_out='$time_absen',
                        status_pulang='$status_out',
                        map_out='$latitude',
                        radius_out='0'
                        WHERE tanggal='$date' AND 
                        user_id='".htmlspecialchars($data_user['user_id'], ENT_QUOTES, 'UTF-8')."' 
                        AND absen_id='$data_absen[absen_id]'";
                  
                  if ($connection->query($update) === false) {
                      echo 'Sepertinya Sistem Kami sedang error!';
                      die($connection->error . __LINE__);
                  } else {
                      echo "success/Terima kasih, {$data_user['nama_lengkap']},\nAbsensi Pulang telah berhasil tercatat pada tanggal " . tanggal_ind($date) . " pukul " . $time_sekarang . ".";

                      if($row_site['whatsapp_active'] =='Y'){
                        if($whatsapp_tipe =='POST'){
                          KirimWa($penerima,$isipesan,$whatsapp_domain,$whatsapp_token,$secret_key);
                        }else{
                          KirimWa($whatsapp_sender,$penerima,$isipesan,$whatsapp_domain,$whatsapp_token);
                        }
                      }
                  }
            
            }else{
                /** Notifikasi belum ada data absen masuk */
                echo'Data Absensi Anda tidak ditemukan, Silahkan absen masuk terlebih dahulu, Absen aktif mulai jam '.$absen_masuk.'';
            }

          } else {
              echo'Waktu absen tidak valid!';
          }
      }
  } else {
      echo'Data pengguna tidak ditemukan!';
  }
}else{           
  echo implode("\n", $error);
}



/** Data Absensi */
break;
case 'data-absensi':

  $query_absen ="SELECT absen.*,user.nama_lengkap,user.kelas FROM absen 
  LEFT JOIN user ON absen.user_id=user.user_id WHERE absen.tanggal='$date' ORDER BY absen_in DESC, absen_out DESC LIMIT 25";
  $result_absen = $connection->query($query_absen);
  if($result_absen->num_rows > 0){
        while($data_absen = $result_absen->fetch_assoc()){
          if(file_exists('../sw-content/absen/'.strip_tags($data_absen['foto_in']??'-.jpg').'')){
              $foto_in = '<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/absen/'.$data_absen['foto_in'].'')).'" height="40">';
          }else{
              $foto_in = '<img src="../sw-content/avatar/avatar.jpg" height="40">';
          }

          if(file_exists('../sw-content/absen/'.strip_tags($data_absen['foto_out']??'-.jpg').'')){
              $foto_out = '<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/absen/'.$data_absen['foto_out'].'')).'" height="40">';
          }else{
              $foto_out = '<img src="../sw-content/avatar/avatar.jpg" height="40">';
          }

        echo'
        <div class="card border-1 mb-2" style="border:solid 1px #e3e3e3;">
          <div class="card-body pt-2">
              <div class="row align-items-center">

                  <div class="col align-self-center">
                    <p class="text-secondary p-0 m-0">'.$data_absen['nama_lengkap'].'</p>
                    <small class="badge badge-primary">'.strip_tags($data_absen['kelas']??'-').'</small>
                  </div>

                <div class="col-auto align-self-center">
                  <figure class="avatar avatar-40 rounded mb-0">
                    '.$foto_in.'
                  </figure>
                </div>

                  <div class="col-4 align-self-center">
                    <small class="text-info">MASUK</small>
                    <p class="text-secondary">'.strip_tags($data_absen['absen_in']??'-').'</p>
                  </div>

                  <div class="col-auto align-self-center">
                  <figure class="avatar avatar-40 rounded mb-0">
                    '.$foto_out.'
                  </figure>
                </div>

                  <div class="col align-self-center">
                    <small class="text-danger">PULANG</small>
                    <p class="text-secondary">' . ((empty($data_absen['absen_out']) || $data_absen['absen_out'] == '00:00:00') ? '-' : strip_tags($data_absen['absen_out']??'-')) . '</p>
                  </div>

              </div>
            </div>
        </div>';
      }
    }else{
      echo'<div class="alert alert-info text-center">
            Data absensi masih kosong!
          </div>';
    }



/* Data Counter */
break;
case'data-counter':
$query = "SELECT 
        u.user_id, 
        COUNT(CASE WHEN a.kehadiran = 'Hadir' THEN 1 END) AS hadir_count,
        COUNT(CASE WHEN a.kehadiran = 'Izin' THEN 1 END) AS izin_count,
        COUNT(CASE WHEN a.kehadiran = 'Hadir' AND a.status_masuk = 'Tepat Waktu' THEN 1 END) AS ontime_count,
        COUNT(CASE WHEN a.kehadiran = 'Hadir' AND a.status_masuk = 'Telat' THEN 1 END) AS telat_count,
        (SELECT COUNT(*) FROM user WHERE active = 'Y') AS total_siswa,  -- Total Siswa Aktif
        (SELECT COUNT(DISTINCT kelas_id) FROM kelas) AS total_kelas  -- Total Kelas (asumsi ada kolom kelas_id)
    FROM 
        user u
    LEFT JOIN 
        absen a ON u.user_id = a.user_id AND a.tanggal = '$date'
    WHERE 
        u.active = 'Y'
    GROUP BY 
        u.user_id
";

// Menjalankan query dan mendapatkan hasil
$result = $connection->query($query);
$row = $result->fetch_assoc();

$belum_absen = $row['total_siswa'] - $row['hadir_count'] - $row['izin_count'];
$persentase = round($row['hadir_count'] / $row['total_siswa'] * 100, 0);

$data_counter = [
    'total_siswa'   => $row['total_siswa'],
    'on_time'       => $row['ontime_count'],
    'terlambat'     => $row['telat_count'],
    'izin'          => $row['izin_count'],
    'belum_absen'   => $belum_absen,
    'total_absen'   => $row['hadir_count'],
    'persentase'    => $persentase
];
echo json_encode($data_counter);


break;
}