<?PHP require_once'../sw-library/sw-config.php';
    require_once'../sw-library/sw-function.php';
    $expired_cookie = time()+60*60*24*3;
    
    if(isset($_COOKIE['siswa'])){
        if(!empty($_COOKIE['siswa'])){
            $siswa = htmlspecialchars(convert("decrypt", $_COOKIE['siswa']??'0'));
            $update_user = "UPDATE user SET status='Offline' WHERE user_id='$siswa'";
            if ($connection && $connection->query($update_user)) {
                setcookie("siswa", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "secure" => true,
                    "httponly" => true,
                    "samesite" => "None"
                ]);
                header("location:./");
                exit();
            } else {
                echo "Terjadi kesalahan saat logout.";
                exit();
            }
        } else {
            echo "Data siswa tidak ditemukan.";
            exit();
        }

    } elseif (isset($_COOKIE['pegawai'])) {
        if (!empty($_COOKIE['pegawai'])) {
            $pegawai = convert("decrypt", $_COOKIE['pegawai']??'0');
            $update = "UPDATE pegawai SET status='Offline' WHERE pegawai_id='$pegawai'";
            if ($connection && $connection->query($update)) {
                //setcookie('pegawai', '', 0, '/');
                //setcookie("pegawai", "", time()-$expired_cookie);
                setcookie("pegawai", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "secure" => true,
                    "httponly" => true,
                    "samesite" => "None"
                ]);
                header("location:./");
                exit();
            } else {
                echo "Terjadi kesalahan saat logout pegawai.";
                exit();
            }
        } else {
            echo "Data pegawai tidak ditemukan.";
            exit();
        }
    
    } elseif (isset($_COOKIE['wali_murid'])) {
        if (!empty($_COOKIE['wali_murid'])) {
            $wali_murid = convert("decrypt", $_COOKIE['wali_murid']??'0');
            $update = "UPDATE wali_murid SET status='Offline' WHERE wali_murid_id='$wali_murid'";
            if ($connection && $connection->query($update)) {
                setcookie("wali_murid", "", [
                    "expires" => time() - 3600,
                    "path" => "/",
                    "secure" => true,
                    "httponly" => true,
                    "samesite" => "None"
                ]);
                header("location:./");
                exit();
            } else {
                echo "Terjadi kesalahan saat logout wali_murid.";
                exit();
            }
        } else {
            echo "Data Wali murid tidak ditemukan.";
            exit();
        }

    }else{
        echo'404';
    }
?>

		
