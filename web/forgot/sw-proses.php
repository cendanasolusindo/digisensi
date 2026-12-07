<?php use PHPMailer\PHPMailer\PHPMailer;
      use PHPMailer\PHPMailer\Exception;
require_once'../../sw-library/sw-config.php';
require_once'../../sw-library/sw-function.php';
require_once '../../sw-library/PHPMailer/Exception.php';
require_once '../../sw-library/PHPMailer/PHPMailer.php';
require_once '../../sw-library/PHPMailer/SMTP.php';

  $iB 			       = getBrowser();
  $browser 		     = $iB['name'].' '.$iB['version'];
  $ip 		         = $_SERVER['REMOTE_ADDR'];
  $time_online     = time();
  
switch (@$_GET['action']){
case 'forgot':
$error = array();
$fields = [
    'username'  => 'Username',
    'role'      => 'Hak akses'
  ];

  foreach ($fields as $key => $label) {
    if (empty($_POST[$key])) {
        $error[] = "$label tidak boleh kosong";
    } else {
        $$key = anti_injection($_POST[$key]);
    }
  }
    
$password_baru = randomPassword();
$password = password_hash($password_baru,PASSWORD_DEFAULT);
if(empty($error)){

    if($role == 'siswa'){
      /** Siswa */
      $query_user="SELECT user_id,nama_lengkap,email FROM user WHERE nisn='$username'";
      $result_user= $connection->query($query_user);
      if($result_user ->num_rows >0){
        $row_user = $result_user->fetch_assoc();

        if($gmail_active =='Y'){
          $mail = new PHPMailer;
          $mail->isSMTP();
          $mail->Host = $gmail_host;
          $mail->Username = $gmail_username; // Email Pengirim
          $mail->Password = $gmail_password; // Isikan dengan Password email pengirim
          $mail->Port = $gmail_port;
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl';
          $mail->Port = 587; 
          //$mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging

          $mail->setFrom($gmail_username, $site_name);  //Email Pengirim
          $mail->addAddress($row_user['email'], $row_user['nama_lengkap']); // Email Penerima

          $mail->isHTML(true); // Aktifkan jika isi emailnya berupa html
          // Subjek email
          $mail->Subject = 'Resset password Baru | '.$site_name.'';

          $mailContent = '<h1>'.$site_name.'</h1><br>
              <h3>Halo, '.$row_user['nama_lengkap'].'</h3><br>
              <p>Selamat akun anda berahsil kami reset ulang, silahkan login dengan password baru dibawah ini<br>
              Email : '.$row_user['email'].'
              <b>Password Baru Anda : '.$password_baru.'</b><br>
              IP : '.$ip.'<br>Browser : '.$browser.'<br><br><br><br>
              Harap simpan baik-baik akun Anda.<br><br>
              Hormat Kami,<br>'.$site_name.'<br>Email otomatis, Mohon tidak membalas email ini</p>';
          $mail->Body = $mailContent;
        }
          
          $update="UPDATE user SET password='$password' WHERE user_id='$row_user[user_id]'";
          
          if($connection->query($update) === false) { 
            die($connection->error.__LINE__); 
            echo'Sepertinya Sistem Kami sedang error!';
          } else{
            echo'success';
            if($gmail_active =='Y'){
              if($mail->send()){
                //echo 'Pesan telah terkirim';
              }else{
                echo 'Mailer Error: Send email hanya bekerja saat online' . $mail->ErrorInfo;
              }
            }
          }
        }else{
          echo'Akun Anda tidak ditemukan, silahkan cek kembali.!';
        }

    }elseif($role =='pegawai'){
      /** Pegawai */
      $query_user="SELECT * FROM pegawai WHERE email='$username'";
      $result_user= $connection->query($query_user);
      if($result_user ->num_rows >0){
        $row_user = $result_user->fetch_assoc();

        if($gmail_active =='Y'){
          $mail = new PHPMailer;
          $mail->isSMTP();
          $mail->Host = $gmail_host;
          $mail->Username = $gmail_username; // Email Pengirim
          $mail->Password = $gmail_password; // Isikan dengan Password email pengirim
          $mail->Port = $gmail_port;
          $mail->SMTPAuth = true;
          $mail->SMTPSecure = 'ssl';
          $mail->Port = 587; 
          //$mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging

          $mail->setFrom($gmail_username, $site_name);  //Email Pengirim
          $mail->addAddress($row_user['email'], $row_user['nama_lengkap']); // Email Penerima

          $mail->isHTML(true); // Aktifkan jika isi emailnya berupa html
          // Subjek email
          $mail->Subject = 'Resset password Baru | '.$site_name.'';

          $mailContent = '<h1>'.$site_name.'</h1><br>
              <h3>Halo, '.$row_user['nama_lengkap'].'</h3><br>
              <p>Selamat akun anda berahsil kami reset ulang, silahkan login dengan password baru dibawah ini<br>
              Email : '.$row_user['email'].'
              <b>Password Baru Anda : '.$password_baru.'</b><br>
              IP : '.$ip.'<br>Browser : '.$browser.'<br><br><br><br>
              Harap simpan baik-baik akun Anda.<br><br>
              Hormat Kami,<br>'.$site_name.'<br>Email otomatis, Mohon tidak membalas email ini</p>';
          $mail->Body = $mailContent;
        }
          
          $update="UPDATE pegawai SET password='$password' WHERE pegawai_id='$row_user[pegawai_id]'";
          if($connection->query($update) === false) { 
            die($connection->error.__LINE__); 
            echo'Sepertinya Sistem Kami sedang error!';
          } else{
            echo'success';
            if($gmail_active =='Y'){
              if($mail->send()){
                //echo 'Pesan telah terkirim';
              }else{
                echo 'Mailer Error: Send email hanya bekerja saat online' . $mail->ErrorInfo;
              }
            }
          }
        }else{
          echo'Akun Anda tidak ditemukan, silahkan cek kembali.!';
        }


    }elseif($tipe=='wali'){
      /** Wali Murid */
        $query_user = "SELECT * FROM wali_murid WHERE email='$username'";
        $result_user= $connection->query($query_user);
        if($result_user ->num_rows >0){
          $row_user = $result_user->fetch_assoc();
            
          if($gmail_active =='Y'){
            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Host = $gmail_host;
            $mail->Username = $gmail_username; // Email Pengirim
            $mail->Password = $gmail_password; // Isikan dengan Password email pengirim
            $mail->Port = $gmail_port;
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 587; 
            //$mail->SMTPDebug = 2; // Aktifkan untuk melakukan debugging
  
            $mail->setFrom($gmail_username, $site_name);  //Email Pengirim
            $mail->addAddress($row_user['email'], $row_user['nama_lengkap']); // Email Penerima
  
            $mail->isHTML(true); // Aktifkan jika isi emailnya berupa html
            // Subjek email
            $mail->Subject = 'Resset password Baru | '.$site_name.'';
  
            $mailContent = '<h1>'.$site_name.'</h1><br>
                <h3>Halo, '.$row_user['nama_lengkap'].'</h3><br>
                <p>Selamat akun anda berahsil kami reset ulang, silahkan login dengan password baru dibawah ini<br>
                Email : '.$row_user['email'].'
                <b>Password Baru Anda : '.$password_baru.'</b><br>
                IP : '.$ip.'<br>Browser : '.$browser.'<br><br><br><br>
                Harap simpan baik-baik akun Anda.<br><br>
                Hormat Kami,<br>'.$site_name.'<br>Email otomatis, Mohon tidak membalas email ini</p>';
            $mail->Body = $mailContent;
          }
        
        
            $update="UPDATE wali_murid SET password='$password' WHERE wali_murid_id='$row_user[wali_murid_id]'";
            if($connection->query($update) === false) { 
              die($connection->error.__LINE__); 
              echo'Sepertinya Sistem Kami sedang error!';
            } else{
              echo'success';
              if($gmail_active =='Y'){
                if($mail->send()){
                  //echo 'Pesan telah terkirim';
                }else{
                  echo 'Mailer Error: Send email hanya bekerja saat online' . $mail->ErrorInfo;
                }
              }
            }
          }else{
            echo'Akun Anda tidak ditemukan, silahkan cek kembali.!';
          }

    }else{
      echo'Silahkan Pilih Level!';
    }

  }else{           
      foreach ($error as $key => $values) {            
        echo"$values\n";
      }
  }
     
break;
}