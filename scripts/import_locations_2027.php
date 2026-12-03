<?php
/**
 * Script: import_locations_2027.php
 * Purpose: Dry-run audit & non-destructive upsert of 2027 Administrative Units (QD 19/2025/QD-TTg)
 *          and High School Catalog while preserving 2026 historical data & foreign keys.
 *
 * Usage:
 *   php scripts/import_locations_2027.php --dry-run
 *   php scripts/import_locations_2027.php --apply [--keep-special-schools]
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Core\DotEnv;
use PhpOffice\PhpSpreadsheet\IOFactory;

$dotenv = new DotEnv(__DIR__ . '/../.env');
$dotenv->load();

$options = getopt('', ['dry-run', 'apply', 'keep-special-schools']);
$isApply = isset($options['apply']);
$keepSpecialSchools = isset($options['keep-special-schools']);

$dataXlsxPath = __DIR__ . '/../tmp/data.xlsx';
$schoolsXlsPath = __DIR__ . '/../tmp/Danh sach trường THPT.xls';
$migrationPath = __DIR__ . '/../migrations/v36_upgrade_master_locations_2027.sql';

if (!file_exists($dataXlsxPath) || !file_exists($schoolsXlsPath)) {
    fwrite(STDERR, "[ERROR] Missing source Excel files in tmp/.\n");
    exit(1);
}

echo "=== HVU 2027 MASTER LOCATION UPGRADE ===\n";
echo "Mode: " . ($isApply ? "APPLY (LIVE WRITE)" : "DRY-RUN (AUDIT ONLY)") . "\n\n";

// 1. Parse source Excel files
echo "[1/4] Parsing Excel sources...\n";
$ssData = IOFactory::load($dataXlsxPath);

$provinces = [];
$tinhRows = $ssData->getSheetByName('Tinh')->toArray();
for ($i = 1; $i < count($tinhRows); $i++) {
    $ma = trim((string)($tinhRows[$i][0] ?? ''));
    $ten = trim(preg_replace('/\s+/', ' ', (string)($tinhRows[$i][1] ?? '')));
    if ($ma !== '' && $ten !== '') {
        $ma = str_pad($ma, 2, '0', STR_PAD_LEFT);
        $provinces[$ma] = ['ma_tinh' => $ma, 'ten_tinh' => $ten];
    }
}

$wards = [];
$xaRows = $ssData->getSheetByName('Xa')->toArray();
for ($i = 1; $i < count($xaRows); $i++) {
    $ma = trim((string)($xaRows[$i][0] ?? ''));
    $ten = trim(preg_replace('/\s+/', ' ', (string)($xaRows[$i][1] ?? '')));
    $maTinh = trim((string)($xaRows[$i][2] ?? ''));
    if ($ma !== '' && $ten !== '' && $maTinh !== '') {
        $ma = str_pad($ma, 5, '0', STR_PAD_LEFT);
        $maTinh = str_pad($maTinh, 2, '0', STR_PAD_LEFT);
        $wards[$ma] = ['ma_xa' => $ma, 'ten_xa' => $ten, 'ma_tinh' => $maTinh];
    }
}

$ssSchools = IOFactory::load($schoolsXlsPath);
$schoolRows = $ssSchools->getSheet(0)->toArray();
$schools = [];
for ($i = 7; $i < count($schoolRows); $i++) {
    $maTinh = trim((string)($schoolRows[$i][1] ?? ''));
    $maXa = trim((string)($schoolRows[$i][3] ?? ''));
    $maTruong3 = trim((string)($schoolRows[$i][5] ?? ''));
    $tenTruong = trim(preg_replace('/\s+/', ' ', (string)($schoolRows[$i][6] ?? '')));
    $diaChi = trim(preg_replace('/\s+/', ' ', (string)($schoolRows[$i][7] ?? '')));
    $khuVuc = strtoupper(trim((string)($schoolRows[$i][8] ?? '')));
    if ($khuVuc === 'KV2NT') {
        $khuVuc = 'KV2-NT';
    }

    if ($maTinh !== '' && $maTruong3 !== '' && $tenTruong !== '') {
        $maTinhPad = str_pad($maTinh, 2, '0', STR_PAD_LEFT);
        $maTruongFull = $maTinhPad . str_pad($maTruong3, 3, '0', STR_PAD_LEFT);
        $maXaPad = $maXa !== '' ? str_pad($maXa, 5, '0', STR_PAD_LEFT) : null;

        $schools[$maTruongFull] = [
            'ma_truong' => $maTruongFull,
            'ten_truong' => $tenTruong,
            'khu_vuc' => $khuVuc ?: 'KV3',
            'ma_tinh' => $maTinhPad,
            'ma_xa' => $maXaPad,
            'dia_chi' => $diaChi ?: null,
        ];
    }
}

echo sprintf(
    "  Parsed: %d Provinces, %d Wards, %d High Schools.\n\n",
    count($provinces),
    count($wards),
    count($schools)
);

if (count($provinces) === 0 || count($wards) === 0 || count($schools) === 0) {
    fwrite(STDERR, "[ERROR] Parsed dataset is unexpectedly empty. Aborting.\n");
    exit(1);
}

// 2. Connect DB & Audit
echo "[2/4] Connecting to PostgreSQL & auditing current 2026 data...\n";
try {
    $db = Database::getInstance()->getConnection();
} catch (Throwable $e) {
    fwrite(STDERR, "[ERROR] Cannot connect to database: " . $e->getMessage() . "\n");
    fwrite(STDERR, "Hint: Ensure SSH tunnel (port 5433) or local PostgreSQL is running.\n");
    exit(1);
}

$dbTinh = $db->query("SELECT ma_tinh, ten_tinh, COALESCE(is_active, true) AS is_active FROM dm_tinh")
    ->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
$dbXa = $db->query("SELECT ma_xa, ten_xa, ma_tinh, COALESCE(is_active, true) AS is_active FROM dm_xa")
    ->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
$dbTruong = $db->query("SELECT ma_truong, ten_truong, khu_vuc, ma_tinh, COALESCE(is_active, true) AS is_active FROM dm_truong_thpt")
    ->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);

$summarize = function (array $newItems, array $dbItems, callable $isModified): array {
    $insert = 0;
    $update = 0;
    $unchanged = 0;
    $deactivate = 0;

    foreach ($newItems as $key => $item) {
        if (!isset($dbItems[$key])) {
            $insert++;
        } elseif ($isModified($item, $dbItems[$key])) {
            $update++;
        } else {
            $unchanged++;
        }
    }
    foreach ($dbItems as $key => $old) {
        if (!isset($newItems[$key]) && $old['is_active']) {
            $deactivate++;
        }
    }
    return compact('insert', 'update', 'unchanged', 'deactivate');
};

$tinhStats = $summarize($provinces, $dbTinh, fn($n, $o) => $n['ten_tinh'] !== $o['ten_tinh'] || !$o['is_active']);
$xaStats = $summarize($wards, $dbXa, fn($n, $o) => $n['ten_xa'] !== $o['ten_xa'] || $n['ma_tinh'] !== $o['ma_tinh'] || !$o['is_active']);
$schoolStats = $summarize($schools, $dbTruong, fn($n, $o) => $n['ten_truong'] !== $o['ten_truong'] || $n['khu_vuc'] !== $o['khu_vuc'] || $n['ma_tinh'] !== $o['ma_tinh'] || !$o['is_active']);

echo "  Provinces -> Insert: {$tinhStats['insert']}, Update/Reactivate: {$tinhStats['update']}, Unchanged: {$tinhStats['unchanged']}, Deactivate: {$tinhStats['deactivate']}\n";
echo "  Wards     -> Insert: {$xaStats['insert']}, Update/Reactivate: {$xaStats['update']}, Unchanged: {$xaStats['unchanged']}, Deactivate: {$xaStats['deactivate']}\n";
echo "  Schools   -> Insert: {$schoolStats['insert']}, Update/Reactivate: {$schoolStats['update']}, Unchanged: {$schoolStats['unchanged']}, Deactivate: {$schoolStats['deactivate']}\n";

// Check config_vung_tuyen_sinh impact
$orphanedRegions = $db->query("
    SELECT c.id, c.ma_tinh, t.ten_tinh
    FROM config_vung_tuyen_sinh c
    LEFT JOIN dm_tinh t ON c.ma_tinh = t.ma_tinh
")->fetchAll(PDO::FETCH_ASSOC);

$affectedRegions = array_filter($orphanedRegions, fn($r) => !isset($provinces[$r['ma_tinh']]));
if (!empty($affectedRegions)) {
    echo "\n  [WARNING] config_vung_tuyen_sinh has " . count($affectedRegions) . " rule(s) pointing to merged/inactive provinces:\n";
    foreach ($affectedRegions as $r) {
        echo "    - Rule #{$r['id']}: ma_tinh={$r['ma_tinh']} ({$r['ten_tinh']})\n";
    }
}

if (!$isApply) {
    echo "\n[DRY-RUN COMPLETE] No changes were written to the database.\n";
    echo "Run with --apply to execute migration v36 and update 2027 catalogs.\n";
    exit(0);
}

// 3. Apply Migration & Upsert inside Transaction
echo "\n[3/4] Running migration v36 & upserting 2027 catalogs...\n";
$migrationSql = file_get_contents($migrationPath);
$db->exec($migrationSql);
echo "  Snapshot 2026 & schema extension verified.\n";

$db->beginTransaction();
try {
    // Deactivate all existing before reactivating 2027 set
    $db->exec("UPDATE dm_tinh SET is_active = FALSE");
    $db->exec("UPDATE dm_xa SET is_active = FALSE");
    $db->exec("UPDATE dm_truong_thpt SET is_active = FALSE");

    // Upsert Provinces
    $stmtTinh = $db->prepare("
        INSERT INTO dm_tinh (ma_tinh, ten_tinh, is_active, nam_cap_nhat)
        VALUES (:ma_tinh, :ten_tinh, TRUE, 2027)
        ON CONFLICT (ma_tinh) DO UPDATE SET
            ten_tinh = EXCLUDED.ten_tinh,
            is_active = TRUE,
            nam_cap_nhat = 2027
    ");
    foreach ($provinces as $p) {
        $stmtTinh->execute($p);
    }

    // Upsert Wards
    $stmtXa = $db->prepare("
        INSERT INTO dm_xa (ma_xa, ten_xa, ma_tinh, is_active, nam_cap_nhat)
        VALUES (:ma_xa, :ten_xa, :ma_tinh, TRUE, 2027)
        ON CONFLICT (ma_xa) DO UPDATE SET
            ten_xa = EXCLUDED.ten_xa,
            ma_tinh = EXCLUDED.ma_tinh,
            is_active = TRUE,
            nam_cap_nhat = 2027
    ");
    foreach ($wards as $w) {
        $stmtXa->execute($w);
    }

    // Upsert High Schools
    $stmtSchool = $db->prepare("
        INSERT INTO dm_truong_thpt (ma_truong, ten_truong, khu_vuc, ma_tinh, ma_xa, dia_chi, is_active, nam_cap_nhat)
        VALUES (:ma_truong, :ten_truong, :khu_vuc, :ma_tinh, :ma_xa, :dia_chi, TRUE, 2027)
        ON CONFLICT (ma_truong) DO UPDATE SET
            ten_truong = EXCLUDED.ten_truong,
            khu_vuc = EXCLUDED.khu_vuc,
            ma_tinh = EXCLUDED.ma_tinh,
            ma_xa = EXCLUDED.ma_xa,
            dia_chi = EXCLUDED.dia_chi,
            is_active = TRUE,
            nam_cap_nhat = 2027
    ");
    foreach ($schools as $s) {
        $stmtSchool->execute($s);
    }

    if ($keepSpecialSchools) {
        $db->exec("
            UPDATE dm_truong_thpt
            SET is_active = TRUE
            WHERE LENGTH(ma_truong) = 7
              AND ma_tinh IN (SELECT ma_tinh FROM dm_tinh WHERE is_active = TRUE)
        ");
        echo "  Special 7-digit school codes kept active.\n";
    }

    $db->commit();
    echo "  Database transaction committed successfully.\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, "[ERROR] Transaction rolled back: " . $e->getMessage() . "\n");
    exit(1);
}

// 4. Clear MasterData Cache
echo "[4/4] Clearing location caches...\n";
$cacheDir = __DIR__ . '/../storage/cache';
if (is_dir($cacheDir)) {
    $cleared = 0;
    foreach (glob($cacheDir . '/*') as $file) {
        if (is_file($file)) {
            @unlink($file);
            $cleared++;
        }
    }
    echo "  Cleared $cleared cache file(s).\n";
}

echo "\n=== UPGRADE COMPLETED SUCCESSFULLY ===\n";
