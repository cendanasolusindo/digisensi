<?php
require_once'../../sw-library/sw-config.php';
require_once'../../sw-library/sw-function.php';
$expired_cookie = time() + 60 * 60 * 24 * 60;

switch (@$_GET['action']){
case 'login':
  $error = array();

  $fields = [
    'username'  => 'Username',
    'password'  => 'Password',
    'role'      => 'Hak akses'
  ];

  foreach ($fields as $key => $label) {
    if (empty($_POST[$key])) {
        $error[] = "$label tidak boleh kosong";
    } else {

        if ($key === 'password') {
            $$key = mysqli_real_escape_string($connection, $_POST[$key]);
        }
        else {
            $$key = mysqli_real_escape_string($connection, $_POST[$key]);
        }
    }
  }

if (empty($error)){

  if($role == 'siswa'){
      $query  ="SELECT user_id,email,nama_lengkap,password FROM user WHERE nisn='$username' LIMIT 1";
      $result = $connection->query($query);
      if($result->num_rows > 0){
        $data_user  = $result->fetch_assoc();
          $user_id_encrypted = convert("encrypt", strip_tags($data_user['user_id']));

          $update= "UPDATE user SET tanggal_login='$date $time', status='Online' WHERE user_id='$data_user[user_id]'";
          $connection->query($update);
          if(password_verify($password,$data_user['password'])) {
            //setcookie('siswa', $user_id_encrypted, $expired_cookie, '/');
            setcookie("siswa", $user_id_encrypted, [
                "expires" => $expired_cookie,
                "path" => "/",
                "secure" => true,
                "httponly" => true,
                "samesite" => "None"
            ]);
            echo'siswa';
          }else{
            echo'Login Gagal karena Password Salah!';
          }
      }else {
        echo'Akun dengan email '.$username.' yang Anda masukkan tidak ditemukan. Pastikan email yang Anda gunakan benar!';
      }

    $connection->close();

  }elseif($role =='pegawai'){
      $query  = "SELECT pegawai_id,email,nama_lengkap,password FROM pegawai WHERE email='$username'";
      $result = $connection->query($query);
      if($result->num_rows > 0){
        $data_user  = $result->fetch_assoc();
        $user_id_encrypted = convert("encrypt", strip_tags($data_user['pegawai_id']));

        $update_user = "UPDATE pegawai SET tanggal_login='$date $time', status='Online' WHERE pegawai_id='$data_user[pegawai_id]'";
        $connection->query($update_user);

        if(password_verify($password,$data_user['password'])) {
            //setcookie('pegawai', $user_id_encrypted, $expired_cookie, '/');
            setcookie("pegawai", $user_id_encrypted, [
                "expires" => $expired_cookie,
                "path" => "/",
                "secure" => true,
                "httponly" => true,
                "samesite" => "None"
            ]);
            echo'pegawai';
        }else{
          echo'Login Gagal karena Password Salah!!';
        }

      }else {
       echo'Akun dengan email '.$username.' yang Anda masukkan tidak ditemukan. Pastikan email yang Anda gunakan benar!';
      }


    }elseif($role =='wali'){
        $query  = "SELECT wali_murid_id,email,nama_lengkap,password FROM wali_murid WHERE email='$username'";
        $result = $connection->query($query);
        if($result->num_rows > 0){
          $data_user    = $result->fetch_assoc();
          $user_id_encrypted = convert("encrypt", strip_tags($data_user['wali_murid_id']));
        
          $update_user = "UPDATE wali_murid SET tanggal_login='$date $time', status='Online' WHERE wali_murid_id='$data_user[wali_murid_id]'";
          $connection->query($update_user);

          if(password_verify($password,$data_user['password'])) {
            //setcookie('wali_murid', $user_id_encrypted, $expired_cookie, '/');
            setcookie("wali_murid", $user_id_encrypted, [
                "expires" => $expired_cookie,
                "path" => "/",
                "secure" => true,
                "httponly" => true,
                "samesite" => "None"
            ]);
            echo'wali-murid';
          }else{
            echo'Login Gagal karena Password Salah!!';
          }

        }else {
          echo'Akun dengan email '.$username.' yang Anda masukkan tidak ditemukan. Pastikan email yang Anda gunakan benar!';
        }
    }else{
      echo'Silahkan pilih Hak akses Login!';
    }

  }else{       
    foreach ($error as $key => $values) {            
      echo"$values\n";
    }
 }
 
break;
}?>