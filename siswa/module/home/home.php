<?php if(empty($connection)){
    header('location:../404');
}else{
if(isset($_COOKIE['siswa'])){
$data_jam = getJam($connection, $hari_ini, 'Siswa');
$query = "SELECT COUNT(*) AS jumlah_pelanggaran FROM pelanggaran 
WHERE MONTH(tanggal) = '$month' AND YEAR(tanggal) = '$year' AND user_id = '{$data_user['user_id']}'";
$result = $connection->query($query);
$data_pelanggaran = $result->fetch_assoc();


$hari_ini_ultah = date("m-d");
$tgl_ultah = date("m-d", strtotime($data_user['tanggal_lahir']));

$show_modal = false;
$umur = 0;
if ($hari_ini_ultah == $tgl_ultah) {
    $show_modal = true;
    $lahir = new DateTime($data_user['tanggal_lahir']);
    $sekarang = new DateTime();
    $umur = $lahir->diff($sekarang)->y;
}
if($show_modal){
echo'
<div class="modal fade modalbox modal-ulangtahun" id="modalUlangTahun" tabindex="-1" data-backdrop="static" 
     data-keyboard="false"
     tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <button type="button" class="close float-right" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <h1>🎂</h1>
                <h3>Selamat ulang tahun!</h3>
                <h5>'.($data_user['nama_lengkap']??'-').'</h5>
                <p>Selamat ulang tahun yang ke-'.$umur.' tahun</p>

                <div class="card bg-default-secondary mb-2">
                    <div class="card-body">
                        <p>Semoga panjang umur, sehat selalu, dimudahkan segala urusan, dan dilimpahkan rezeki serta kebahagiaan.<br>
                        Semoga setiap langkahmu selalu diberkahi. 🤲</p>
                    </div>
                </div>

                <button class="btn btn-md btn-primary rounded" data-dismiss="modal" aria-label="Close">Terimakasih 🤲</button>

            </div>
        </div>
    </div>
</div>';
}
echo'
<main class="flex-shrink-0 main has-footer s-widodo.com home-page">
    <div class="mb-2 mt-2" style="position: relative;">
        <h4 class="clock text-center text-white mb-0"></h4>
        <p class="text-white text-center">'.format_hari_tanggal($date).'</p>
    </div>

    <div class="card bg-default-secondary mb-2">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-auto text-left">
                    <div class="avatar avatar-40 rounded-circle position-relative">
                        <figure class="background">';
                            if(file_exists('../sw-content/avatar/'.$data_user['avatar'].'')){
                                echo'<img src="data:image/gif;base64,'.base64_encode(file_get_contents('../sw-content/avatar/'.$data_user['avatar'].'')).'" height="40">';
                            }else{
                                echo'<img src="../sw-content/avatar/avatar.jpg" height="40">';
                            }
                        echo'
                        </figure>
                    </div>
                </div>
                <div class="col text-left">
                    <h5 class="text-white mb-0">'.strip_tags($data_user['nama_lengkap']??'-').'</h5>
                    <div class="text-white">
                        '.$data_user['nisn'].'
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-default-secondary shadow-default">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col text-left">';
                if ($data_jam) {
                    echo'Jam Sekolah: '.$data_jam['jam_masuk'].' - '.$data_jam['jam_pulang'].'';
                }else{
                    echo'Tidak ada!';
                }
                echo'
                </div>
            </div>
        <hr>
        <!-- Menu -->

        <div class="row">
           <div class="col-6 col-md-6">';
            if (!$data_absen) {
                echo'<a href="absen-in">';
            }else{
                echo'<a href="javascript:void(0);">';
            }
            echo'
                <div class="card border-0">
                    <div class="card-body button-absent" style="padding:15px 5px">
                            <div class="col align-self-center">
                                <span class="material-icons text-primary">login</span>
                                <p class="mb-0">Jam Masuk</p>';
                                    if (!$data_absen) {
                                        echo'
                                        <p class="small text-secondary">Belum absen</p>';
                                    }else{
                                        if ($data_absen['absen_in'] === null) {
                                            $absen_in = $data_absen['kehadiran'];
                                        } else {
                                            $absen_in = $data_absen['absen_in'];
                                        }
                                        echo'
                                        <p class="small text-secondary">'.$absen_in.'</p>';
                                    }
                            echo'
                            </div>
                    </div>
                </div>
                </a>
            </div>
            
            <div class="col-6 col-md-6">';
                if (!$data_absen) {
                    echo'<a href="javascript:void(0);">';
                }else{
                   if($data_absen['kehadiran'] == 'Hadir'){
                        echo'<a href="absen-out">';
                    }else{
                        echo'<a href="javascript:void(0);">';
                    }
                }
                echo'
                <div class="card border-0">
                    <div class="card-body button-absent" style="padding:15px 5px">
                            <div class="col align-self-center">
                                <span class="material-icons text-warning">logout</span>
                                <p class="mb-0">Jam Pulang</p>';
                                if (!$data_absen) {
                                    echo'
                                    <p class="small text-secondary">Belum absen</p>';
                                }else{
                                    if ($data_absen['absen_out'] === null) {
                                        $absen_out = 'Belum absen';
                                    } else {
                                        $absen_out = $data_absen['absen_out'];
                                    }

                                    if(!$data_absen['kehadiran'] == 'Hadir'){
                                        echo'<p class="small text-secondary">Belum absen</p>';
                                    }else{
                                        echo'<p class="small text-secondary">'.$absen_out.'</p>';
                                    }
                                }
                            echo'
                            </div>
                        </div>
                    </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <div class="main-container">
        <div class="container mb-4">
            <div class="card">
                <div class="card-body text-center ">
                    <div class="row justify-content-equal no-gutters">
                        <div class="col-4 col-md-2 mb-3">
                            <a href="./izin">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                    <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/009-contract.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                                <p class="text-secondary"><small>Izin</small></p>
                            </a>
                        </div>

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./pelanggaran">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                    <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/001-football-card.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                    <span class="counter text-white">'.($data_pelanggaran['jumlah_pelanggaran']??'0').'</span>
                                </div>
                            <p class="text-secondary"><small>Pelanggaran</small></p>
                            </a>
                        </div>

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./sanksi-pelanggaran">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                    <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/002-data-breach.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                            <p class="text-secondary"><small>Sanksi Pelanggaran</small></p>
                            </a>
                        </div>

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./nilai">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                    <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/001-verification.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                            <p class="text-secondary"><small>Nilai</small></p>
                            </a>
                        </div>
        
                        <div class="col-4 col-md-2 mb-3">
                            <a href="./histori-absen">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/008-documentation.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                            <p class="text-secondary"><small>Rekap Absensi</small></p>
                            </a>
                        </div>

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./rekap-absen-ekbm">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/004-registered.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                            <p class="text-secondary"><small>Rekap E-KBM</small></p>
                            </a>
                        </div>
                    </div>

                    <button class="btn btn-sm btn-outline-secondary rounded" id="more-expand-btn">Show more <span class="ml-2 small material-icons">expand_more</span></button>
                    <div class="row justify-content-equal no-gutters" id="more-expand">

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./kartu-nama">
                            <div class="icon icon-60 rounded mb-1 bg-light text-default">
                            <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/010-id-card.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                            </div>
                            <p class="text-secondary"><small>Id Card</small></p>
                            </a>
                        </div>
                        <div class="col-4 col-md-2 mb-3">
                            <a href="./recognition">
                            <div class="icon icon-60 rounded mb-1 bg-light text-default">
                            <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/001-facial-recognition.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                            </div>
                            <p class="text-secondary"><small>Recognition</small></p>
                            </a>
                        </div>

                        <div class="col-4 col-md-2 mb-3">
                            <a href="./blog">
                            <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/001-informative.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                            </div>
                            <p class="text-secondary"><small>Informasi</small></p>
                            </a>
                        </div>

                         <div class="col-4 col-md-2 mb-3">
                            <a href="./profile">
                            <div class="icon icon-60 rounded mb-1 bg-light text-default">
                            <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/002-user.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                            </div>
                            <p class="text-secondary"><small>Profile</small></p>
                            </a>
                        </div>


                        <div class="col-4 col-md-2 mb-3">
                            <a href="./setting">
                                <div class="icon icon-60 rounded mb-1 bg-light text-default">
                                <img src="data:image/png;base64,'.base64_encode(file_get_contents('../template/img/icons/006-skills.png')).'" alt="s-widodo.com" class="image-block imaged w36">
                                </div>
                                <p class="text-secondary"><small>Setting</small></p>
                            </a>
                        </div>
    
                        

                    </div>
                </div>
        </div> 
    </div>

    <div class="container mb-2">
            <div class="row">
            <div class="col-12">
                <h6 class="subtitle mb-3">Statistik
                <select class="select select-change select-transparent text-secondary" required>';
                $bulan_nama =array(1=>"Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember");
                for($bulan=1; $bulan<=12; $bulan++){
                    if($bulan<=$month ) {
                        echo'<option value="'.$bulan.'" selected>'.$bulan_nama[$bulan].'</option>';
                    }else { 
                        echo'<option value="'.$bulan.'">'.$bulan_nama[$bulan].'</option>'; 
                    }
                }
                echo'
                </select>
                <span class="text-secondary">'.$year.'</span>
                </h6>
                
            </div>
           
            <div class="col-6 col-md-3">
                <div class="card border-0 mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto pr-0">
                                <div class="avatar avatar-40 border-0 bg-default-light rounded-circle text-default">
                                    <i class="fas fa-user-check"></i>
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <h6 class="mb-1">Hadir</h6>
                                <p class="small text-secondary result-hadir">0</p>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto pr-0">
                                <div class="avatar avatar-40 border-0 bg-default-light rounded-circle text-default">
                                    <i class="fas fa-user-clock"></i>
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <h6 class="mb-1">Telat</h6>
                                <p class="small text-secondary result-telat">0</p>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto pr-0">
                                <div class="avatar avatar-40 border-0 bg-default-light rounded-circle text-default">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <h6 class="mb-1">Izin</h6>
                                <p class="small text-secondary result-izin">0</p>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto pr-0">
                                <div class="avatar avatar-40 border-0 bg-default-light rounded-circle text-default">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                            </div>
                            <div class="col align-self-center">
                                <h6 class="mb-1">E-KBM</h6>
                                <p class="small text-secondary result-e-kbm">0</p>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div>

            </div>
        </div>

            
        <div class="container">';
            $query_slide = "SELECT * FROM slider WHERE active ='Y'";
            $result_slide = $connection->query($query_slide);
            if($result_slide->num_rows > 0){
                echo'
                <!-- Swiper intro -->
                <div class="swiper-container introduction text-white">
                    <div class="swiper-wrapper">';
                    while ($data_slide = $result_slide->fetch_assoc()){
                        echo'
                        <div class="swiper-slide slider overflow-hidden text-center">
                            <a href="'.strip_tags($data_slide['slider_url']).'">
                                <div class="align-self-center">';
                                if($data_slide['foto']== NULL && file_exists('../sw-content/slider/'.($data_slide['foto']??"-.jpg").'')){
                                    echo'
                                    <img src="../template/img/sw-big.jpg" alt="'.strip_tags($data_slide['slider_nama']).'" class="mw-100">';
                                }else{
                                    echo'
                                    <img src="data:image/png;base64,'.base64_encode(file_get_contents('../sw-content/slider/'.$data_slide['foto'].'')).'" alt="'.strip_tags($data_slide['slider_nama']).'" class="mw-100">';
                                }
                                echo'
                                </div>
                            </a>
                        </div>';
                    }
                echo'   
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination"></div>
                </div>';
            }
        
        /** Artikel Terbaru */
        echo'
        <div class="row">
            <div class="col">
                <h6 class="subtitle mb-0">Informasi</h6>
            </div>
            <div class="col-auto"><a href="blog" class="float-right small">View All</a></div>
        </div>';

        $query_artikel="SELECT artikel_id,judul,domain,foto,deskripsi,kategori,date FROM artikel WHERE active='Y' ORDER BY artikel_id DESC LIMIT 5";
        $result_artikel = $connection->query($query_artikel);
        if($result_artikel->num_rows > 0){
        echo'
        <div class="swiper-container swiper-home-article text-center mb-2 mt-2">
            <div class="swiper-wrapper mb-2">';
                while ($data_artikel = $result_artikel->fetch_assoc()){
                    $judul = strip_tags($data_artikel['judul']);
                    if(strlen($judul ) >30)$judul= substr($judul,0,30).'..';
                    echo'
                    <div class="card border-0 mb-4 overflow-hidden swiper-slide">
                        <div class="card-body h-150 position-relative">
                            <a href="./blog-'.strip_tags($data_artikel['artikel_id']).'-'.strip_tags($data_artikel['domain']).'" class="background" data-toggle="tooltip" data-placement="top" title="'.strip_tags($data_artikel['judul']).'">';
                                if(file_exists('../sw-content/artikel/'.($data_artikel['foto']??'-.jpg').'')){
                                    echo'<img src="../sw-content/artikel/'.$data_artikel['foto'].'" height="150">';
                                }else{
                                    echo'<img src="../sw-content/thumbnail.jpg" height="150">';
                                }
                        echo' 
                            </a>
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><small class="text-secondary">'.$data_artikel['date'].'</small></p>
                            <a href="./blog-'.strip_tags($data_artikel['artikel_id']).'-'.strip_tags($data_artikel['domain']).'" title="'.strip_tags($data_artikel['judul']).'">
                                <p class="mb-0">'.$judul.'</p>
                            </a>
                        </div>
                    </div>';
                  }     
                echo'
                </div>
                <div class="swiper-pagination"></div>
            </div>';
            }else{
                echo'<div class="alert alert-info mt-2">Saat ini belum ada artikel</div>';
            }

            echo'
            </div>

             
    </div>
</main>';
}}?>