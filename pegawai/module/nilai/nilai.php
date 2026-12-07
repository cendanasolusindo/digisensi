<?php if(empty($connection) AND !isset($_COOKIE['pegawai'])){
    header('location:../404');
}else{ 
echo'
<main class="flex-shrink-0 main has-footer s-widodo.com">
    <div class="main-container s-widodo.com">
        <div class="container mb-4 s-widodo.com">
            <div class="card shadow-default s-widodo.com">
                <div class="card-body s-widodo.com">
                
                    <div class="row input-daterange datepicker-filter align-items-center s-widodo.com">
                        <div class="col-md-6 s-widodo.com">
                            <select class="form-control kelas search mb-1 mt-1" required>
                                <option value="">Semua Kelas</option>';
                                $query_kelas = "SELECT * FROM kelas WHERE parent_id != 0 ORDER BY nama_kelas ASC";
                                $result_kelas = $connection->query($query_kelas);
                                while ($data_kelas = $result_kelas->fetch_assoc()) {
                                    echo'<option value="'.$data_kelas['nama_kelas'].'">'.$data_kelas['nama_kelas'].'</option>';
                                }
                                echo'
                            </select>
                        </div>

                        <div class="col-md-6 s-widodo.com">
                            <select class="form-control siswa search mb-1" name="siswa" required>
                                <option value="">Semua Siswa</option>
                            </select>
                        </div>

                        <div class="col-md-6 s-widodo.com">
                            <select class="form-control tahun-ajaran search mb-1" required>';
                                $query_tahun = mysqli_query($connection, "SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran ASC");
                                while ($row = mysqli_fetch_assoc($query_tahun)) {
                                    echo'<option value="'.$row['tahun_ajaran'].'">'.$row['tahun_ajaran'].'</option>';
                                }
                                echo'
                            </select>
                        </div>

                        <div class="col-md-6 s-widodo.com">
                            <select name="semester" class="form-control semester-filter search mb-1" required>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                    
                    </div>
                </div>
            </div>
        </div>

        <div class="container mb-4 s-widodo.com">
            <div class="load-nilai postList s-widodo.com"></div>
        </div>
    </div>

    
    <!-- Modal Add  -->
    <div class="modal fade modalbox modal-add s-widodo.com" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-md modal-dialog-centered s-widodo.com" role="document">
            <div class="modal-content s-widodo.com">
            <form class="form-add s-widodo.com" role="form" method="post" action="javascript:;" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" class="d-none id s-widodo.com" name="id" value="" readonly required>
                <div class="modal-header s-widodo.com">
                    <h5 class="modal-title s-widodo.com"></h5>
                    <button type="button" class="close s-widodo.com" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>

                <div class="modal-body s-widodo.com">
                    <div class="form-group s-widodo.com">
                        <label class="form-control-label s-widodo.com">Kelas</label>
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

                </div>
                <div class="modal-footer s-widodo.com">
                    <button type="submit" class="btn btn-primary btn-save s-widodo.com">Simpan</button>
                    <button type="button" class="btn btn-secondary btn-close s-widodo.com">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <div class="btn-floating s-widodo.com">
        <button type="submit" class="btn btn-add btn-primary s-widodo.com"><span class="material-icons s-widodo.com">add_circle</span></button>
        <button type="submit" class="btn btn-warning btn-print s-widodo.com text-white"><span class="material-icons s-widodo.com">print</span></button>
    </div>

</main>';
}?>