<?php if(empty($connection) AND !isset($_COOKIE['pegawai'])){
  echo'<title>Access Denied</title>';
  exit;
}else{
require_once'../../../sw-library/sw-config.php'; 
require_once'../../../sw-library/sw-function.php';
require_once'../../../sw-library/fpdf/fpdf.php';
require_once'../../oauth/user.php';
    
$filterParts = [];
$tahun_ajaran  = isset($_GET['tahun_ajaran']) ? strip_tags($_GET['tahun_ajaran']) : '';
$semester      = isset($_GET['semester']) ? strip_tags($_GET['semester']) : '';
$filterParts[] = "nilai_siswa.semester='$semester' AND nilai_siswa.tahun_ajaran='$tahun_ajaran'";

if (!empty($_GET['kelas'])) {
    $kelas = htmlentities($_GET['kelas']??'0');
    $filterParts[] = "nilai_siswa.kelas='$kelas'";
}

if (!empty($_GET['siswa'])) {
    $siswa = htmlentities($_GET['siswa']??'0');
    $filterParts[] = "nilai_siswa.user_id='$siswa'";
}

$filter = 'WHERE ' . implode(' AND ', $filterParts);

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap
FROM nilai_siswa
LEFT JOIN user ON user.user_id = nilai_siswa.user_id
$filter AND nilai_siswa.pegawai_id='{$data_user['pegawai_id']}'
ORDER BY nilai_siswa.nilai_siswa_id DESC
LIMIT 10";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {

class PDFWithFooter extends FPDF {
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . ' dari {nb} | Dicetak pada ' . date('d-m-Y H:i'), 0, 0, 'C');
    }
}

/** Buat Footer Dan halaman */
$pdf = new PDFWithFooter();
$pdf->AliasNbPages(); 
$pdf->AddPage('L', 'A4');


if(file_exists('../../../sw-content/'.($site_kop??'-logo.png').'')){
  $kopPath = '../../../sw-content/'.strip_tags($site_kop).'';
}else{
  $kopPath = '../../../sw-content/'.strip_tags($site_logo).'';
}


$pageWidth = $pdf->GetPageWidth();
$imageWidth = 190;
$centerX = ($pageWidth - $imageWidth) / 2;
$pdf->Image($kopPath, $centerX, 10, $imageWidth);
$pdf->Ln(28);

$pdf->Line(10, $pdf->GetY(), 285, $pdf->GetY());
$pdf->Ln(5);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 3, 'Laporan Nilai Siswa', 0, 1, 'L');
$pdf->Ln(5);


// Table Header
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(200, 200, 200);
$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(50, 8, 'Nama Siswa', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Kelas', 1, 0, 'C', true);
$pdf->Cell(55, 8, 'Mata Pelajaran', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Semester', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Tahun Ajaran', 1, 0, 'C', true);

$pdf->Cell(15, 8, 'Tugas', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'UTS', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'UAS', 1, 0, 'C', true);

$pdf->Cell(15, 8, 'Akhir', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'Predikat', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Status', 1, 1, 'C', true);

// Table Data
$pdf->SetFont('Arial', '', 8);
$no = 1;
while ($data = $result_nilai->fetch_assoc()) {

    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(50, 8, strip_tags($data['nama_lengkap'] ?? '-'), 1);
    $pdf->Cell(20, 8, strip_tags($data['kelas'] ?? '-'), 1);
    $pdf->Cell(55, 8, strip_tags($data['mata_pelajaran'] ?? '-'), 1);
    $pdf->Cell(20, 8, strip_tags($data['semester'] ?? '-'), 1);
    $pdf->Cell(20, 8, strip_tags($data['tahun_ajaran'] ?? '-'), 1);

    $pdf->Cell(15, 8, strip_tags($data['nilai_tugas'] ?? '0'), 1, 0, 'C');
    $pdf->Cell(15, 8, strip_tags($data['nilai_uts'] ?? '0'), 1, 0, 'C');
    $pdf->Cell(15, 8, strip_tags($data['nilai_uas'] ?? '0'), 1, 0, 'C');

    $pdf->Cell(15, 8, strip_tags($data['nilai_akhir'] ?? '0'), 1, 0, 'C');
    $pdf->Cell(15, 8, strip_tags($data['predikat'] ?? '-'), 1, 0, 'C');
    $pdf->Cell(25, 8, strip_tags($data['status_ketuntasan'] ?? '-'), 1, 0, 'C');
    $pdf->Ln();
}

    $pdf->SetFont('Arial', '', 10);
    $pdf->Ln(20);

    // Tanggal dan tempat di kanan
    $pdf->Cell(170, 6, '', 0, 0); // Kosongkan kiri
    $pdf->Cell(20); // Margin kiri (offset 20)
    $pdf->Cell(90, 6, $row_site['kabupaten'] . ', ' . tgl_indo($date), 0, 1, 'L');

    $pdf->Cell(20); // Margin kiri (offset 20)
    // Hormat Saya di kiri, Kepala Sekolah di kanan
    $pdf->Cell(20, 6, 'Hormat Saya,', 0, 0, 'L');
    $pdf->Cell(150, 6, '', 0, 0); // Spacer
    $pdf->Cell(90, 6, 'Kepala Sekolah', 0, 1, 'L');

    // Tambahkan stempel di atas nama kepala sekolah
   $stempelPath = '../../../sw-content/'.($row_site['stempel']??'stempel.png').'';
    if (file_exists($stempelPath)) {
        // Ambil ukuran gambar
        list($width, $height) = getimagesize($stempelPath);

        $desiredWidth = 45; // mm
        $desiredHeight = ($height / $width) * $desiredWidth;

        $xStempel = 20 + 20 + 95 + 60;
        $yStempel = $pdf->GetY() - 5; 
        
        // Gambar dengan ukuran yang dihitung
        $pdf->Image($stempelPath, $xStempel, $yStempel, $desiredWidth, $desiredHeight);
    }

    $pdf->Ln(25);

    // Nama pegawai di kiri, nama kepala sekolah di kanan
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(20); // Margin kiri (offset 20)
    $pdf->Cell(20, 6, strip_tags($data_user['nama_lengkap'] ?? ''), 0, 0, 'L');
    $pdf->Cell(150, 6, '', 0, 0); // Spacer
    $pdf->Cell(90, 6, strip_tags($row_site['kepala_sekolah'] ?? '-'), 0, 1, 'L');
    
    // NIP pegawai di kiri, NIP kepala sekolah di kanan
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(20); // Margin kiri (offset 20)
    $pdf->Cell(20, 6, 'NIP. ' . ($data_user['nip'] ?? '-'), 0, 0, 'L');
    $pdf->Cell(150, 6, '', 0, 0); // Spacer
    $pdf->Cell(90, 6, 'NIP. ' . ($row_site['nip_kepala_sekolah'] ?? '-'), 0, 1, 'L');

    $pdf->Output('I', 'Laporan_Nilai_siswa_'.$date.'.pdf');

}else{
  echo'<title>Data Nilai Siswa</title>
  <style>
       body {
            font-family: Arial, Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Box Style */
        .box {
            background-color: #ffffff;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }

        /* Heading Text Style */
        .box h1 {
            font-size: 24px;
            color: #333;
            margin-bottom: 20px;
        }

        /* Message Text Style */
        .box p {
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }

        /* Button Style */
        .box button {
            background-color: #ff6f61;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .box button:hover {
            background-color: #ff4a3b;
        }

        /* Animasi Fade-in */
        .box {
            opacity: 0;
            animation: fadeIn 1s forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
     <div class="box">
        <h1>Data Izin Tidak Ditemukan</h1>
        <p>Mohon periksa kembali data yang Anda masukkan atau coba lagi nanti.</p>
        <button onclick="window.close();">Tutup</button>
    </div>';
}}

?>