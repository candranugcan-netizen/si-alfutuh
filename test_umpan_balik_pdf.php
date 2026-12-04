<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\EraporController;
use App\Models\Erapor;
use Illuminate\Http\Request;

$erapor = Erapor::with(['siswa.kelas', 'tahunAjaran', 'nilai'])->find(2);
if (!$erapor) {
    echo "Erapor ID 2 tidak ditemukan\n";
    exit(1);
}

$controller = app(EraporController::class);

// 1. Test preview HTML (umpan_balik_ortu kosong)
$reqPreview = Request::create('/test', 'GET', ['preview' => '1']);
$htmlIndikator = $controller->cetakIndikator($erapor, $reqPreview)->render();
$htmlPerkembangan = $controller->cetakLaporanPerkembangan($erapor, $reqPreview)->render();
$htmlLengkap = $controller->cetakLengkap($erapor, $reqPreview)->render();

echo "Indikator has UMPAN BALIK: " . (strpos($htmlIndikator, 'UMPAN BALIK ORANG TUA / WALI:') !== false ? 'YES' : 'NO') . "\n";
echo "Indikator has dotted lines: " . (strpos($htmlIndikator, 'border-bottom: 1px dotted') !== false ? 'YES' : 'NO') . "\n";
echo "Perkembangan has Umpan Balik: " . (strpos($htmlPerkembangan, 'Umpan Balik Orang Tua / Wali:') !== false ? 'YES' : 'NO') . "\n";
echo "Lengkap has UMPAN BALIK: " . (strpos($htmlLengkap, 'UMPAN BALIK ORANG TUA / WALI:') !== false ? 'YES' : 'NO') . "\n";

// 2. Test PDF generation (umpan_balik_ortu kosong)
$reqPdf = Request::create('/test', 'GET');
$pdf1 = $controller->cetakIndikator($erapor, $reqPdf);
$pdf2 = $controller->cetakLaporanPerkembangan($erapor, $reqPdf);
$pdf3 = $controller->cetakLengkap($erapor, $reqPdf);
echo "PDF Indikator size: " . strlen($pdf1->getContent()) . " bytes\n";
echo "PDF Perkembangan size: " . strlen($pdf2->getContent()) . " bytes\n";
echo "PDF Lengkap size: " . strlen($pdf3->getContent()) . " bytes\n";

// 3. Test dengan umpan_balik_ortu terisi (in-memory)
$erapor->umpan_balik_ortu = "Terima kasih ustadzah atas bimbingannya.";
$htmlFilled = $controller->cetakLengkap($erapor, $reqPreview)->render();
echo "Filled text rendered: " . (strpos($htmlFilled, 'Terima kasih ustadzah atas bimbingannya.') !== false ? 'YES' : 'NO') . "\n";
echo "Filled hides dotted lines: " . (strpos($htmlFilled, 'border-bottom: 1px dotted') === false ? 'YES' : 'NO') . "\n";
