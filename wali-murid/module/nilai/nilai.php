<?php if(empty($connection) AND !isset($_COOKIE['wali_murid'])){
    header('location:./404');
}else{
echo'
<main class="flex-shrink-0 main has-footer s-widodo.com">
    <div class="main-container s-widodo.com">
        <div class="container mb-4 s-widodo.com">
            <div class="card shadow-default s-widodo.com">
                <div class="card-body s-widodo.com">
                
                    <div class="row input-daterange datepicker-filter align-items-center s-widodo.com">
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


    <div class="btn-floating s-widodo.com">
        <button type="submit" class="btn btn-warning btn-print s-widodo.com text-white"><span class="material-icons s-widodo.com">print</span></button>
    </div>

</main>';
}?>