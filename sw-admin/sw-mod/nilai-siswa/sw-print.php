<?php use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
if(!isset($_COOKIE['ADMIN_KEY']) && !isset($_COOKIE['KEY'])){
  header('location:./login/');
  exit;
}else{
require_once '../../../sw-library/sw-config.php';
require_once '../../../sw-library/sw-function.php';
require_once '../../login/user.php';
$no = 0;
$no = 0;
$total_bobot = 0; 

switch (@$_GET['action']){
case 'print':

$filterParts = [];

$kelas            = isset($_GET['kelas']) ? htmlentities($_GET['kelas']) : '';
$siswa            = isset($_GET['siswa']) ? htmlentities($_GET['siswa']) : '';
$mata_pelajaran   = isset($_GET['mata_pelajaran']) ? htmlentities($_GET['mata_pelajaran']) : '';
$tahun_ajaran     = isset($_GET['tahun_ajaran']) ? htmlentities($_GET['tahun_ajaran']) : '';
$semester         = isset($_GET['semester']) ? htmlentities($_GET['semester']) : '';

if (!empty($siswa)) {
    $filterParts[] = "nilai_siswa.user_id = '$siswa'";
}

if (!empty($kelas)) {
    $filterParts[] = "nilai_siswa.kelas = '$kelas'";
}

if (!empty($mata_pelajaran)) {
    $filterParts[] = "nilai_siswa.mata_pelajaran = '$mata_pelajaran'";
}

if (!empty($tahun_ajaran)) {
    $filterParts[] = "nilai_siswa.tahun_ajaran = '$tahun_ajaran'";
}

if (!empty($semester)) {
    $filterParts[] = "nilai_siswa.semester = '$semester'";
}

$filter = '';
if (!empty($filterParts)) {
    $filter = 'WHERE ' . implode(' AND ', $filterParts);
}

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap, user.kelas
    FROM nilai_siswa
    INNER JOIN user 
        ON nilai_siswa.user_id = user.user_id
    $filter
    ORDER BY nilai_siswa.nilai_siswa_id DESC";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {

echo'
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="s-widodo.com">
    <meta name="author" content="s-widodo.com">
    <title>Laporan Nilai Siswa</title>
    <style>

    body{font-family:Arial,Helvetica,sans-serif}
    .text-center{
      text-align: center;
    }
    
    .kop {
      position:relative;
      display:contents;
      margin:0px 0px 20px 0px;
    }

    .kop img{
      width:100%;
      height:auto;
    }

    table.datatable{
      width:100%;
      background-color:#fff;
      border-collapse:collapse;
      border-width:1px;
      border-color:#b3b3b3;
      border-style:solid;
      color:#000;
      margin:10px 0px 0px 0px;
  }
    table.datatable td,table.datatable th{
      border-width:1px;
      border-color:#b3b3b3;
      border-style:solid;
      padding:5px;text-align:left;
      
    }
    table.datatable th{
      background-color:#666666;
      color:#ffffff;
    }
    table.datatable td.text-center,
    table.datatable th.text-center{text-align:center}

    .badge {
      font-size: 66%;
      font-weight: 600;
      line-height: 1;
      display: inline-block;
      padding: 0.35rem 0.375rem;
      transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out;
      text-align: center;
      vertical-align: baseline;
      white-space: nowrap;
      border-radius: 0.375rem;
    }
    .badge-success {
      color: #1aae6f;
      background-color: #b0eed3;
    }
    
    .badge-danger {
      color: #f80031;
      background-color: #fdd1da;
    }

    .rounded {
      border-radius: 0.375rem !important;
    }

    </style>
      <script>
        window.onafterprint = window.close;
        window.print();
      </script>
</head>
<body>

  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="kop text-center">';
        if(file_exists("../../../sw-content/$site_kop")){
          echo'
          <img src="../../../sw-content/'.$site_kop.'" class="img-responsive imaged w100">';
        }
        echo'
        </div>

        <h3 class="text-center" style="margin:0px">LAPORAN NILAI SISWA</h3>
      </div>

      <div class="col-md-12">
          <table class="datatable mt-3">
              <thead>
                <tr>
                  <th style="width:20px" class="text-center">No</th>
                  <th>Nama Siswa</th>
                  <th>Kelas</th>
                  <th>Mata Pelajaran</th>
                  <th>Tahun Ajaran</th>
                  <th>Semester</th>
                  <th>Nilai Tugas</th>
                  <th>Nilai Uts</th>
                  <th>Nilai Uas</th>
                  <th>Nilai Akhir</th>
                  <th>Predikat</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>';
               while ($data_nilai = $result_nilai->fetch_assoc()){$no++;
                echo'
                <tr>
                    <td class="text-center">'.$no.'</td>
                    <td>'.strip_tags($data_nilai['nama_lengkap']).'</td>
                    <td>'.strip_tags($data_nilai['kelas']).'</td>
                    <td>'.strip_tags($data_nilai['mata_pelajaran']).'</td>
                    <td>'.strip_tags($data_nilai['tahun_ajaran']).'</td>
                    <td>'.strip_tags($data_nilai['semester']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['nilai_tugas']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['nilai_uts']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['nilai_uas']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['nilai_akhir']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['predikat']).'</td>
                    <td class="text-center">'.strip_tags($data_nilai['status_ketuntasan']).'</td>
                </tr>';
                }
              echo'
              </tbody>
          </table>

          <table style="width:100%;margin-top:30px">
            <tr>
              <td style="width:60%;text-align:left;vertical-align:top;">
             
              </td>

              <td style="width:40%;text-align:left;vertical-align:top;">
              '.$row_site['kabupaten'].', '.tgl_indo($date).'<br>
                <strong>Kepala Sekolah</strong><br>
              '.(file_exists("../../../sw-content/".strip_tags($row_site['stempel']??'stempel.png')) 
                ? '<img src="../../../sw-content/'.strip_tags($row_site['stempel']??'stempel.png').'" style="width:160px;height:auto;margin-left: -40px;"><br>' 
                : '').'
              <b>'.strip_tags($row_site['kepala_sekolah']??'').'</b><br>
              NIP. '.($row_site['nip_kepala_sekolah']??'-').'
              </td>
            </tr>
          </table>
      </div>
    </div>
  </div>
</body>
</html>';

}else{
  echo'<div style="font-size:30px;text-align:center;margin-top:30px;">Data tidak ditemukan</div>
  <center><button onclick="window.close();" style="background:#111111;padding:8px 20px;color:#ffffff;border-radius:10px;">KEMBALI</button></center>';
}


break;
case'pdf':
require_once '../../../sw-library/fpdf/fpdf.php';


$filterParts = [];

$kelas            = isset($_GET['kelas']) ? htmlentities($_GET['kelas']) : '';
$siswa            = isset($_GET['siswa']) ? htmlentities($_GET['siswa']) : '';
$mata_pelajaran   = isset($_GET['mata_pelajaran']) ? htmlentities($_GET['mata_pelajaran']) : '';
$tahun_ajaran     = isset($_GET['tahun_ajaran']) ? htmlentities($_GET['tahun_ajaran']) : '';
$semester         = isset($_GET['semester']) ? htmlentities($_GET['semester']) : '';

if (!empty($siswa)) {
    $filterParts[] = "nilai_siswa.user_id = '$siswa'";
}

if (!empty($kelas)) {
    $filterParts[] = "nilai_siswa.kelas = '$kelas'";
}

if (!empty($mata_pelajaran)) {
    $filterParts[] = "nilai_siswa.mata_pelajaran = '$mata_pelajaran'";
}

if (!empty($tahun_ajaran)) {
    $filterParts[] = "nilai_siswa.tahun_ajaran = '$tahun_ajaran'";
}

if (!empty($semester)) {
    $filterParts[] = "nilai_siswa.semester = '$semester'";
}

$filter = '';
if (!empty($filterParts)) {
    $filter = 'WHERE ' . implode(' AND ', $filterParts);
}

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap, user.kelas
    FROM nilai_siswa
    INNER JOIN user 
        ON nilai_siswa.user_id = user.user_id
    $filter
    ORDER BY nilai_siswa.nilai_siswa_id DESC";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {

// PDF Setup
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


if(file_exists("../../../sw-content/".strip_tags($site_kop??'logo.jpg')."")){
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

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 3, 'LAPORAN NILAI SISWA', 0, 1, 'C');
$pdf->Ln(5);


// Table Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 200, 200);

$pdf->Cell(10, 8, 'No', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Nama Siswa', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Kelas', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Mata Pelajaran', 1, 0, 'C', true);
$pdf->Cell(35, 8, 'Tahun Pelajaran', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Semester', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'Tugas', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'UTS', 1, 0, 'C', true);
$pdf->Cell(15, 8, 'UAS', 1, 0, 'C', true);
$pdf->Cell(18, 8, 'Akhir', 1, 0, 'C', true);
$pdf->Cell(18, 8, 'Predikat', 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Status', 1, 0, 'C', true);
$pdf->Ln();
// Table Data
$pdf->SetFont('Arial', '', 10);
while ($data_nilai = $result_nilai->fetch_assoc()){$no++;
    $pdf->Cell(10, 8, $no++, 1, 0, 'C');
    $pdf->Cell(40, 8, strip_tags($data_nilai['nama_lengkap']), 1);
    $pdf->Cell(20, 8, strip_tags($data_nilai['kelas']), 1);
    $pdf->Cell(40, 8, strip_tags($data_nilai['mata_pelajaran']), 1);
    $pdf->Cell(35, 8, strip_tags($data_nilai['tahun_ajaran']), 1);
    $pdf->Cell(20, 8, strip_tags($data_nilai['semester']), 1);
    $pdf->Cell(15, 8, strip_tags($data_nilai['nilai_tugas']), 1, 0, 'C');
    $pdf->Cell(15, 8, strip_tags($data_nilai['nilai_uts']), 1, 0, 'C');
    $pdf->Cell(15, 8, strip_tags($data_nilai['nilai_uas']), 1, 0, 'C');
    $pdf->Cell(18, 8, strip_tags($data_nilai['nilai_akhir']), 1, 0, 'C');
    $pdf->Cell(18, 8, strip_tags($data_nilai['predikat']), 1, 0, 'C');
    $pdf->Cell(25, 8, strip_tags($data_nilai['status_ketuntasan']), 1, 0, 'C');
    $pdf->SetTextColor(0, 0, 0);
    $pdf->Ln();
}


  $pdf->Ln(20);

  // Tanda tangan kiri (Pegawai) dan kanan (Kepala Sekolah)
  $pdf->SetFont('Arial', '', 10);
  $pdf->Ln(20);

  // Tanggal dan tempat di kanan
  $pdf->Cell(170, 6, '', 0, 0); // Kosongkan kiri
  $pdf->Cell(20); // Margin kiri (offset 20)
  $pdf->Cell(90, 6, $row_site['kabupaten'] . ', ' . tgl_indo($date), 0, 1, 'L');

  $pdf->Cell(20); // Margin kiri (offset 20)
  // Hormat Saya di kiri, Kepala Sekolah di kanan
  $pdf->SetFont('Arial', 'B', 10);
  $pdf->Cell(20, 6, 'Wali Kelas,', 0, 0, 'L');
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
  $pdf->Cell(20, 6, strip_tags($data_wali['nama_lengkap'] ?? ''), 0, 0, 'L');
  $pdf->Cell(150, 6, '', 0, 0); // Spacer
  $pdf->Cell(90, 6, strip_tags($row_site['kepala_sekolah'] ?? '-'), 0, 1, 'L');
  
  // NIP pegawai di kiri, NIP kepala sekolah di kanan
  $pdf->SetFont('Arial', '', 10);
  $pdf->Cell(20); // Margin kiri (offset 20)
  $pdf->Cell(20, 6, 'NIP. ' . ($data_wali['nip'] ?? '-'), 0, 0, 'L');
  $pdf->Cell(150, 6, '', 0, 0); // Spacer
  $pdf->Cell(90, 6, 'NIP. ' . ($row_site['nip_kepala_sekolah'] ?? '-'), 0, 1, 'L');
  $pdf->Output('I', 'Nilai_siswa_'. $tanggal . '.pdf');

}else{
  echo'<div style="font-size:30px;text-align:center;margin-top:30px;">Data tidak ditemukan</div>
  <center><button onclick="window.close();" style="background:#111111;padding:8px 20px;color:#ffffff;border-radius:10px;">KEMBALI</button></center>';
}


/** Download Excel */
break;
case'excel';
require '../../../sw-library/PhpSpreadsheet/autoload.php';



$filterParts = [];

$kelas            = isset($_GET['kelas']) ? htmlentities($_GET['kelas']) : '';
$siswa            = isset($_GET['siswa']) ? htmlentities($_GET['siswa']) : '';
$mata_pelajaran   = isset($_GET['mata_pelajaran']) ? htmlentities($_GET['mata_pelajaran']) : '';
$tahun_ajaran     = isset($_GET['tahun_ajaran']) ? htmlentities($_GET['tahun_ajaran']) : '';
$semester         = isset($_GET['semester']) ? htmlentities($_GET['semester']) : '';

if (!empty($siswa)) {
    $filterParts[] = "nilai_siswa.user_id = '$siswa'";
}

if (!empty($kelas)) {
    $filterParts[] = "nilai_siswa.kelas = '$kelas'";
}

if (!empty($mata_pelajaran)) {
    $filterParts[] = "nilai_siswa.mata_pelajaran = '$mata_pelajaran'";
}

if (!empty($tahun_ajaran)) {
    $filterParts[] = "nilai_siswa.tahun_ajaran = '$tahun_ajaran'";
}

if (!empty($semester)) {
    $filterParts[] = "nilai_siswa.semester = '$semester'";
}

$filter = '';
if (!empty($filterParts)) {
    $filter = 'WHERE ' . implode(' AND ', $filterParts);
}

$query_nilai = "SELECT nilai_siswa.*, user.nama_lengkap, user.kelas
    FROM nilai_siswa
    INNER JOIN user 
        ON nilai_siswa.user_id = user.user_id
    $filter
    ORDER BY nilai_siswa.nilai_siswa_id DESC";
$result_nilai = $connection->query($query_nilai);
if ($result_nilai->num_rows > 0) {
    

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
// Set header style
$style_col = [
  'font' => ['bold' => true],
  'alignment' => [
    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
  ],
  'borders' => [
    'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
  ],
  'fill' => [
    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
    'startColor' => ['argb' => 'FFC0C0C0']
  ]
];

// Set row style
$style_row = [
  'alignment' => [
    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
  ],
  'borders' => [
    'top' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE],
    'right' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE],
    'bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE],
    'left' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_NONE]
  ]
];


  // Set judul
  $sheet->setCellValue('A1', 'LAPORAN NILAI SISWA');
  $sheet->mergeCells('A1:J1');
  $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);

  // Mengatur alignment (ratakan ke tengah)
  $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
  $sheet->getStyle('A2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

  // Tambahkan style untuk font dan ukuran teks
  $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);
  $sheet->getStyle('A2')->getFont()->setSize(12);
  
  // Header tabel
  $headers = [
    'No',
    'Nama Siswa',
    'Kelas',
    'Mata Pelajaran',
    'Tahun Pelajaran',
    'Semester',
    'Nilai Tugas',
    'Nilai UTS',
    'Nilai UAS',
    'Nilai Akhir',
    'Predikat',
    'Ketuntasan'
];
  $sheet->fromArray($headers, NULL, 'A4');

  $col = 'A';
  foreach ($headers as $header) {
    $sheet->setCellValue($col . '3', $header);
    $sheet->getStyle($col . '3')->applyFromArray($style_col);
    $sheet->getColumnDimension($col)->setAutoSize(14); // Set auto width for each column
    $col++;
  }

  $row = 4;
  $no = 0;
  while ($data_nilai = $result_nilai->fetch_assoc()){$no++;
        
      $sheet->setCellValue('A' . $row, $no++);
      $sheet->setCellValue('B' . $row, $data_nilai['nama_lengkap'] ?? '');
      $sheet->setCellValue('C' . $row, $data_nilai['kelas'] ?? '-');
      $sheet->setCellValue('D' . $row, $data_nilai['mata_pelajaran'] ?? '-');
      $sheet->setCellValue('E' . $row, $data_nilai['tahun_ajaran'] ?? '-');
      $sheet->setCellValue('F' . $row, $data_nilai['semester'] ?? '-');
      $sheet->setCellValue('G' . $row, $data_nilai['nilai_tugas'] ?? '0');
      $sheet->setCellValue('H' . $row, $data_nilai['nilai_uts'] ?? '0');
      $sheet->setCellValue('I' . $row, $data_nilai['nilai_uas'] ?? '0');
      $sheet->setCellValue('J' . $row, $data_nilai['nilai_akhir'] ?? '0');
      $sheet->setCellValue('K' . $row, $data_nilai['predikat'] ?? '-');
      $sheet->setCellValue('L' . $row, $data_nilai['status_ketuntasan'] ?? '-');

      $row++;
    }

    // Atur lebar kolom
    foreach (range('A', 'J') as $col) {
      $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $lastColIndex = count($headers);
    $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColIndex);
    $lastRow = $row - 1; // baris terakhir yang berisi data
    $range = 'A3:' . $lastColumn . $lastRow;
    $borderStyle = [
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => ['argb' => 'FF000000']
            ]
        ]
    ];

    $sheet->getStyle($range)->applyFromArray($borderStyle);

    // Baris untuk tanggal (sekitar di atas tanda tangan, kanan)
    $row = $row + 3;
    // Tanggal + kabupaten
    $sheet->setCellValue('E' . $row, ''.$row_site['kabupaten'].', ' . tgl_indo(date('Y-m-d')) . '');
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

    // Label tanda tangan
    $row++;
    $sheet->setCellValue('A' . $row, 'Wali Murid');
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

    $sheet->setCellValue('E' . $row, 'Kepala Sekolah');
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
    $sheet->getStyle('E' . $row)->getFont()->setItalic(true);

    // Ruang kosong tanda tangan (3 baris)
    $row++;
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $row++;
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $row++;
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->mergeCells('E' . $row . ':G' . $row);

    // Nama Wali Murid & Kepala Sekolah
    $row++;
    $sheet->setCellValue('A' . $row, ''.strip_tags($data_wali['nama_lengkap']??'').'' );
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->getStyle('A' . $row)->getFont()->setBold(true);
    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

    $sheet->setCellValue('E' . $row, ''.strip_tags($row_site['kepala_sekolah']??'').'' );
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $sheet->getStyle('E' . $row)->getFont()->setBold(true);
    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

    // NIP Wali Murid & Kepala Sekolah
    $row++;
    $sheet->setCellValue('A' . $row, 'NIP. ' . ($data_wali['nip'] ?? '-'));
    $sheet->mergeCells('A' . $row . ':D' . $row);
    $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);

    $sheet->setCellValue('E' . $row, 'NIP. ' . ($row_site['nip_kepala_sekolah'] ?? '-'));
    $sheet->mergeCells('E' . $row . ':G' . $row);
    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);

    $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);

    // Simpan sebagai file Excel
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Laporan_nilai_siswa_' . $date . '.xlsx"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;

} else {
    echo '<div style="font-size:30px;text-align:center;margin-top:30px;">Data tidak ditemukan</div>
    <center><button onclick="window.close();" style="background:#111111;padding:8px 20px;color:#ffffff;border-radius:10px;">KEMBALI</button></center>';
}

break;
}}