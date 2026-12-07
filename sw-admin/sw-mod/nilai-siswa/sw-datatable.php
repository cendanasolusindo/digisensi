<?php 
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login');
  exit;
}else{
    require_once'../../../sw-library/sw-config.php';
    require_once'../../../sw-library/sw-function.php';
    $onlick = "','";
    $onlick = explode(",",$onlick);
    $filter = NULL;

    if(!empty($_POST['modifikasi'])){
        $modifikasi = convert('decrypt', $_POST['modifikasi']);
    }else{
        $modifikasi ='N';
    }
    
    if(!empty($_POST['modifikasi'])){
        $hapus = convert('decrypt', $_POST['hapus']);
    }else{
        $hapus ='N';
    }

    $filterParts = [];
  

    if (!empty($_POST['kelas'])) {
        $kelas= htmlentities($_POST['kelas']);
        $filterParts[] = "nilai_siswa.kelas='$kelas'";
    }

    if (!empty($_POST['siswa'])) {
        $siswa = htmlentities($_POST['siswa']);
        $filterParts[] = "nilai_siswa.user_id='$siswa'";
    }

    if (!empty($_POST['mata_pelajaran'])){
        $mata_pelajaran = htmlentities($_POST['mata_pelajaran']);
        $filterParts[] = "nilai_siswa.mata_pelajaran='$mata_pelajaran'";
    }

    if (!empty($_POST['tahun_ajaran'])) {
        $tahun_ajaran = htmlentities($_POST['tahun_ajaran']);
        $filterParts[] = "nilai_siswa.tahun_ajaran='$tahun_ajaran'";
    }

    if (!empty($_POST['semester'])) {
        $semester = htmlentities($_POST['semester']);
        $filterParts[] = "nilai_siswa.semester='$semester'";
    }

    if (!empty($_POST['kelas'])){
        $filter = 'WHERE ' . implode(' AND ', $filterParts);
    }

    $aColumns = [
        'nilai_siswa.nilai_siswa_id',
        'user.nama_lengkap',
        'user.kelas',
        'nilai_siswa.kelas',
        'nilai_siswa.mata_pelajaran',
        'nilai_siswa.semester',
        'nilai_siswa.tahun_ajaran',
        'nilai_siswa.nilai_tugas',
        'nilai_siswa.nilai_uts',
        'nilai_siswa.nilai_uas',
        'nilai_siswa.nilai_akhir',
        'nilai_siswa.predikat',
        'nilai_siswa.status_ketuntasan'
    ];

    $sIndexColumn = "nilai_siswa_id";
    $sTable = "nilai_siswa
        INNER JOIN user 
            ON user.user_id = nilai_siswa.user_id";
    $gaSql['user'] = DB_USER;
    $gaSql['password'] = DB_PASSWD;
    $gaSql['db'] = DB_NAME;
    $gaSql['server'] = DB_HOST;

    $gaSql['link'] =  new mysqli($gaSql['server'], $gaSql['user'], $gaSql['password'], $gaSql['db']);

    $sLimit = "";
    if (isset($_GET['iDisplayStart']) && $_GET['iDisplayLength'] != '-1')
    {
        $sLimit = "LIMIT ".mysqli_real_escape_string($gaSql['link'], $_GET['iDisplayStart']).", ".
            mysqli_real_escape_string($gaSql['link'], $_GET['iDisplayLength']);
    }

    $sOrder = "ORDER BY nilai_siswa_id DESC";
    if (isset($_GET['iSortCol_0']))
    {
        $sOrder = "ORDER BY nilai_siswa_id DESC";
        for ($i=0; $i<intval($_GET['iSortingCols']) ; $i++)
        {
            if ($_GET['bSortable_'.intval($_GET['iSortCol_'.$i])] == "true")
            {
                $sOrder .= $aColumns[ intval($_GET['iSortCol_'.$i])]."
                    ".mysqli_real_escape_string($gaSql['link'], $_GET['sSortDir_'.$i]) .", ";
            }
        }

        $sOrder = substr_replace($sOrder, "", -2);
        if ($sOrder == "ORDER BY nilai_siswa_id DESC")
        {
            $sOrder = "ORDER BY nilai_siswa_id DESC";
        }
    }

    $sWhere = "$filter";
    if (isset($_GET['sSearch']) && $_GET['sSearch'] != "")
    {
        $sWhere = "WHERE (";
        for ($i=0; $i<count($aColumns); $i++)
        {
            $sWhere .= $aColumns[$i]." LIKE '%".mysqli_real_escape_string($gaSql['link'], $_GET['sSearch'])."%' OR ";
        }
        $sWhere = substr_replace($sWhere, "", -3);
        $sWhere .= ')';
    }

    for ($i=0 ; $i<count($aColumns); $i++)
    {
        if (isset($_GET['bSearchable_'.$i]) && $_GET['bSearchable_'.$i] == "true" && $_GET['sSearch_'.$i] != '')
        {
            if ($sWhere == "")
            {
                $sWhere = "WHERE ";
            }
            else
            {
                $sWhere .= " AND ";
            }
            $sWhere .= $aColumns[$i]." LIKE '%".mysqli_real_escape_string($gaSql['link'], $_GET['sSearch_'.$i])."%' ";
        }
    }

    $sQuery = " SELECT SQL_CALC_FOUND_ROWS ".str_replace(" , ", " ", implode(", ", $aColumns))."
        FROM $sTable
        $sWhere
        $sOrder
        $sLimit ";
    $rResult = mysqli_query($gaSql['link'], $sQuery);

    $sQuery = "SELECT FOUND_ROWS()";
    $rResultFilterTotal = mysqli_query($gaSql['link'], $sQuery);
    $aResultFilterTotal = mysqli_fetch_array($rResultFilterTotal);
    $iFilteredTotal = $aResultFilterTotal[0];

    $sQuery = "SELECT COUNT(".$sIndexColumn.") FROM   $sTable";
    $rResultTotal = mysqli_query($gaSql['link'], $sQuery);
    $aResultTotal = mysqli_fetch_array($rResultTotal);
    $iTotal = $aResultTotal[0];

    $output = array( 
       // "sEcho" => intval($_GET['sEcho']),
        "iTotalRecords" => $iTotal,
        "iTotalDisplayRecords" => $iFilteredTotal,
        "aaData" => array()
    );

    $no = 0;
    while ($aRow = mysqli_fetch_array($rResult)){$no++;
      extract($aRow);
        $row = array();
        
            if($modifikasi =='Y'){
                $btn_update = '<a href="javascript:void(0)" data-id="'.htmlentities(convert('encrypt', $aRow['nilai_siswa_id']??'-')).'" class="table-action table-action-primary btn-update" data-toggle="tooltip" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>';
            }else{
                $btn_update ='<a href="javascript:void(0)" class="table-action table-action-primary btn-tooltip btn-error" data-toggle="tooltip"  data-placement="right" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>';
            }

            if($hapus =='Y'){
                $btn_hapus ='<a href="javascript:void(0)" class="table-action table-action-delete btn-tooltip btn-delete" data-toggle="tooltip" data-id="'.htmlentities(convert('encrypt', $aRow['nilai_siswa_id']??'-')).'" title="Hapus">
                    <i class="fas fa-trash"></i>
                </a>';
            }else{
                $btn_hapus ='<a href="javascript:void(0)" class="table-action table-action-delete btn-tooltip btn-error" data-toggle="tooltip" data-placement="right" title="Hapus">
                <i class="fas fa-trash"></i>
                </a>';
            }

            $row[] = '<div class="text-center">'.$no.'</div>';
            $row[] = ''.($aRow['nama_lengkap'] ?? '-').'<br>
                    <span class="badge badge-primary">'.$aRow['kelas'].'</span>';
            $row[] = ($aRow['mata_pelajaran'] ?? '-');
            $row[] = '<span class="badge badge-info">'.$aRow['semester'].'</span>
                    <span class="badge badge-dark text-white">'.$aRow['tahun_ajaran'].'</span>';
            $row[] = ($aRow['nilai_tugas'] ?? '0');
            $row[] = ($aRow['nilai_uts'] ?? '0');
            $row[] = ($aRow['nilai_uas'] ?? '0');
            $row[] = ($aRow['nilai_akhir'] ?? '0');
            $row[] = '
                <span class="badge badge-info">'.($aRow['predikat'] ?? '-').'</span>
                <span class="badge badge-'.(($aRow['status_ketuntasan'] == "Tuntas") ? 'success' : 'danger').'">
                    '.($aRow['status_ketuntasan'] ?? '-').'
                </span>';

            $row[] = '<div class="text-center">
                        '.$btn_update.'
                        '.$btn_hapus.'
                    </div>';
    
        $output['aaData'][] = $row;
   
    }
    echo json_encode($output);
  
}