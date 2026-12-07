<?PHP
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}else{
$query_role ="SELECT lihat,modifikasi,hapus FROM role WHERE modul_id='21' AND level_id='$current_user[level]'";
$result_role = $connection->query($query_role);
if($result_role->num_rows > 0){
  $data_role = $result_role->fetch_assoc();

switch(@$_GET['op']){
default:
echo'
<span class="modifikasi d-none">'.convert('encrypt', $data_role['modifikasi']).'</span>
<span class="hapus d-none">'.convert('encrypt',$data_role['hapus']).'</span>
<div class="header bg-primary pb-6">
  <div class="container-fluid">
    <div class="header-body">
      <div class="row align-items-center py-4">
        <div class="col-lg-6 col-7">
          <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-links breadcrumb-dark">
              <li class="breadcrumb-item"><a href="./"><i class="fas fa-home"></i> Dashboard</a></li>
              <li class="breadcrumb-item active" aria-current="page">Nilai Siswa</li>
            </ol>
          </nav>
        </div>
        
      </div>
    </div>
  </div>
</div>

  <!-- Page content -->
  <div class="container-fluid mt--6">
    <div class="row">
        <div class="col-md-8">
          <div class="card pb-3">
            <!-- Card header -->
            <div class="card-header mb-2">
              <h3 class="mb-0 text-left float-left">Nilai Siswa</h3>
               <div class="float-right">
                <div class="dropdown">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="download" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      Download
                    </button>
                    <div class="dropdown-menu" aria-labelledby="download">
                      <button class="dropdown-item btn-download" type="button" data="print"><i class="fas fa-print"></i>PRINT</button>
                      <button class="dropdown-item btn-download" type="button" data="pdf"><i class="fas fa-file-pdf"></i> PDF</button>
                      <button class="dropdown-item btn-download" type="button" data="excel"><i class="far fa-file-excel"></i> EXCEL</button>
                    </div>
                  </div>
              </div>
            </div>';
            if($data_role['lihat']=='Y'){
              echo'
              <div class="table-responsive">
              <table class="table align-items-center table-flush table-striped datatable" style="width:100%">
                <thead class="thead-light">
                  <tr>
                    <th class="text-center" width="5">No</th>
                    <th>Nama Siswa</th>
                    <th>Mata Pelajaran</th>
                    <th>Tahun Ajaran</th>
                    <th>Nilai Tugas</th>
                    <th>Nilai Uts</th>
                    <th>Nilai Uas</th>
                    <th>Nilai Akhir</th>
                    <th>Predikat</th>
                    <th class="text-center" width="10">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                </tbody>
              </table>
              </div>';
            }else{
              hak_akses();
            }
            echo'
          </div>
          </div>

          <div class="col-md-4">
            <div class="card ">
              <div class="card-header mb-2">
                <h3 class="mb-0 text-left float-left">Input Nilai Siswa</h3>
              </div>

              <div class="card-body">
                <form class="form-add" role="form" action="javascript:;">
                  <input type="hidden" class="form-control id d-none" name="id" readonly>
                  

          
                  <div class="form-group">
                    <label>Kelas</label>
                    <select class="form-control kelas" name="kelas" required>
                    <option value="">Pilih Kelas</option>';
                    $query_kelas = "SELECT * FROM kelas WHERE parent_id != 0 ORDER BY nama_kelas ASC";
                    $result_kelas = $connection->query($query_kelas);
                      while ($data_kelas = $result_kelas->fetch_assoc()) {
                        echo'<option value="'.$data_kelas['nama_kelas'].'">'.$data_kelas['nama_kelas'].'</option>';
                      }
                    echo'
                    </select>
                  </div>

                  <div class="form-group s-widodo.com">
                        <label class="form-control-label s-widodo.com">Siswa</label>
                        <select class="form-control user_id siswa" name="user_id" required>
                            <option value="">Pilih Siswa</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Tahun Ajaran</label>
                            <select class="form-control tahun_ajaran" name="tahun_ajaran" required>
                                <option value="">Pilih Tahun Ajaran</option>';
                                $query_tahun = mysqli_query($connection, "SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran ASC");
                                while ($row = mysqli_fetch_assoc($query_tahun)) {
                                    echo'<option value="'.$row['tahun_ajaran'].'">'.$row['tahun_ajaran'].'</option>';
                                }
                                echo'
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-control semester" required>
                                <option value="">Pilih</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Mata Pelajaran</label>
                            <select class="form-control mata_pelajaran" name="mata_pelajaran" required>
                            <option value="">Pilih Mata Pelajaran</option>';
                            $query_matkul = "SELECT id,nama_mapel FROM mata_pelajaran ORDER BY nama_mapel ASC";
                            $result_matkul = $connection->query($query_matkul);
                            while($data_matkul = $result_matkul->fetch_assoc()){
                                echo'<option value="'.strip_tags($data_matkul['nama_mapel']??'-').'">'.strip_tags($data_matkul['nama_mapel']??'-').'</option>';
                            }
                            echo'
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai Tugas</label>
                            <input type="number" name="nilai_tugas" class="form-control nilai_tugas" min="0" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai UTS</label>
                            <input type="number" name="nilai_uts" class="form-control nilai_uts" min="0" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai UAS</label>
                            <input type="number" name="nilai_uas" class="form-control nilai_uas" min="0" required>
                        </div>

                    </div>

                  <hr>';
                  if($data_role['modifikasi']=='Y'){
                      echo'
                      <button type="submit" class="btn  btn-primary btn-save"><i class="far fa-save"></i> Simpan</button>
                      <button class="btn btn-secondary btn-reset" type="reset"><i class="fas fa-undo"></i> Reset</button>';
                    }else{
                      echo'
                      <button class="btn btn-primary" disabled><i class="far fa-save"></i> Simpan</button>';
                    }
                  echo'
                </form>
              </div>
             </div>

          </div>
      </div>';
  break;
  }
  }else{
    theme_404();
  }
}?>

  