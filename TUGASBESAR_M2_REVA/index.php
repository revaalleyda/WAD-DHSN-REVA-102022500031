<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "event_db";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = @new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("<h3>Koneksi MySQL gagal</h3><p>" . htmlspecialchars($conn->connect_error) .
        "</p><p>Pastikan MySQL sudah dinyalakan di XAMPP/Laragon, lalu cek user/password di bagian atas index.php.</p>");
}
$conn->set_charset("utf8mb4");
$conn->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4");
$conn->select_db($db);
$conn->query("CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    tanggal DATE NOT NULL,
    lokasi VARCHAR(150) NOT NULL,
    kapasitas INT NOT NULL,
    status ENUM('Draft','Dibuka','Selesai') NOT NULL DEFAULT 'Draft',
    deskripsi TEXT
)");

if ($conn->query("SELECT COUNT(*) c FROM events")->fetch_assoc()['c'] == 0) {
    $contoh = [
        ["Workshop Laravel untuk Pemula", "2026-11-15", "Gedung Tokong Nanas", 100, "Dibuka", "Workshop pengenalan Laravel untuk mahasiswa yang baru belajar membuat website."],
        ["Seminar Karier Dunia IT", "2026-11-22", "Auditorium Telkom University", 300, "Dibuka", "Seminar tentang peluang karier di bidang teknologi informasi."],
        ["Workshop UI/UX Design", "2026-11-29", "Gedung Tokong Nanas", 80, "Dibuka", "Belajar dasar riset pengguna dan membuat desain antarmuka di Figma."],
        ["Talkshow Startup Digital", "2026-12-06", "Aula Gedung Bangkit", 150, "Draft", "Talkshow bersama founder startup lokal."],
        ["Workshop Data Analysis", "2026-09-10", "Lab Komputer", 50, "Selesai", "Pengolahan dan visualisasi data untuk pemula."],
        ["Seminar Keamanan Siber", "2026-09-20", "Auditorium Telkom University", 250, "Selesai", "Mengenal ancaman siber dan cara mencegahnya."],
    ];
    $stmt = $conn->prepare("INSERT INTO events (nama,tanggal,lokasi,kapasitas,status,deskripsi) VALUES (?,?,?,?,?,?)");
    foreach ($contoh as $c) {
        $stmt->bind_param("sssiss", ...$c);
        $stmt->execute();
    }
}

function e($s) { return htmlspecialchars((string)$s); }

$STATUS = ['Draft', 'Dibuka', 'Selesai'];
$PESAN  = ['tambah' => 'Event berhasil ditambahkan.', 'ubah' => 'Perubahan berhasil disimpan.', 'hapus' => 'Event berhasil dihapus.'];

$aksi  = $_GET['aksi'] ?? 'index';
$id    = (int)($_GET['id'] ?? 0);
$event = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($aksi == 'delete') {
        $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: index.php?pesan=hapus");
        exit;
    }

    $nama = trim($_POST['nama'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $lokasi = trim($_POST['lokasi'] ?? '');
    $kapasitas = (int)($_POST['kapasitas'] ?? 0);
    $status = in_array($_POST['status'] ?? '', $STATUS) ? $_POST['status'] : 'Draft';
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    $f = compact('nama', 'tanggal', 'lokasi', 'kapasitas', 'status', 'deskripsi');

    if ($nama == '' || $tanggal == '' || $lokasi == '') {
        $error = "Nama, tanggal, dan lokasi wajib diisi.";
    } elseif ($kapasitas < 1) {
        $error = "Kapasitas minimal 1 orang.";
    } elseif ($aksi == 'create') {
        $stmt = $conn->prepare("INSERT INTO events (nama,tanggal,lokasi,kapasitas,status,deskripsi) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssiss", $nama, $tanggal, $lokasi, $kapasitas, $status, $deskripsi);
        $stmt->execute();
        header("Location: index.php?pesan=tambah");
        exit;
    } elseif ($aksi == 'edit') {
        $stmt = $conn->prepare("UPDATE events SET nama=?,tanggal=?,lokasi=?,kapasitas=?,status=?,deskripsi=? WHERE id=?");
        $stmt->bind_param("sssissi", $nama, $tanggal, $lokasi, $kapasitas, $status, $deskripsi, $id);
        $stmt->execute();
        header("Location: index.php?aksi=show&id=$id&pesan=ubah");
        exit;
    }
}

if ($aksi == 'show' || $aksi == 'edit') {
    $stmt = $conn->prepare("SELECT * FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $event = $stmt->get_result()->fetch_assoc();
    if (!$event) { header("Location: index.php"); exit; }
}

if ($aksi == 'index') {
    $cari   = trim($_GET['cari'] ?? '');
    $status = $_GET['status'] ?? '';
    $like   = "%$cari%";
    $stmt = $conn->prepare("SELECT * FROM events WHERE nama LIKE ? AND (?='' OR status=?) ORDER BY tanggal DESC");
    $stmt->bind_param("sss", $like, $status, $status);
    $stmt->execute();
    $result = $stmt->get_result();

    $r = $conn->query("SELECT COUNT(*) total, COALESCE(SUM(status='Dibuka'),0) dibuka,
            COALESCE(SUM(status='Draft'),0) draft, COALESCE(SUM(status='Selesai'),0) selesai FROM events")->fetch_assoc();
}

if (!isset($f)) {
    $f = $event ?? ['nama'=>'','tanggal'=>'','lokasi'=>'','kapasitas'=>'','status'=>'Draft','deskripsi'=>''];  
}

$bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
function tgl($t) { global $bulan; $x = strtotime($t); return date("j", $x) . " " . $bulan[(int)date("n", $x)] . " " . date("Y", $x); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Event - Telkom University</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
    <div class="merek">Telkom University<small>Manajemen Event</small></div>
    <a href="index.php">Event</a>
    <a class="kanan-menu" href="#" onclick="alert('Fitur login belum dibuat.'); return false;">Logout</a>
</div>

<div class="isi">

<?php if (isset($_GET['pesan'], $PESAN[$_GET['pesan']])): ?>
    <div class="pesan"><?= e($PESAN[$_GET['pesan']]) ?></div>
<?php endif; ?>

<?php if ($aksi == 'index'): ?>

    <h1>Data Event</h1>

    <div class="kartu-row">
        <div class="kartu"><b><?= (int)$r['total'] ?></b>Total event</div>
        <div class="kartu"><b><?= (int)$r['dibuka'] ?></b>Sedang dibuka</div>
        <div class="kartu"><b><?= (int)$r['draft'] ?></b>Draft</div>
        <div class="kartu"><b><?= (int)$r['selesai'] ?></b>Selesai</div>
    </div>

    <p><a class="tombol" href="?aksi=create">+ Tambah Event</a></p>

    <form class="filter" method="get">
        Cari: <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="Nama event">
        Status:
        <select name="status">
            <option value="">Semua</option>
            <?php foreach ($STATUS as $s): ?>
                <option <?= $status == $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <button class="tombol" type="submit">Filter</button>
        <a class="tombol tombol-abu" href="index.php">Reset</a>
    </form>

    <table>
        <tr><th>No</th><th>Nama Event</th><th>Tanggal</th><th>Lokasi</th><th>Kapasitas</th><th>Status</th><th>Aksi</th></tr>
        <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($row['nama']) ?></td>
            <td><?= tgl($row['tanggal']) ?></td>
            <td><?= e($row['lokasi']) ?></td>
            <td><?= (int)$row['kapasitas'] ?></td>
            <td><span class="lencana lencana-<?= strtolower($row['status']) ?>"><?= e($row['status']) ?></span></td>
            <td>
                <a href="?aksi=show&id=<?= $row['id'] ?>">Detail</a> |
                <a href="?aksi=edit&id=<?= $row['id'] ?>">Edit</a> |
                <a class="hapus" href="#" onclick="hapus(<?= $row['id'] ?>); return false;">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($no == 1): ?>
        <tr><td colspan="7" class="kosong">Tidak ada event yang cocok.</td></tr>
        <?php endif; ?>
    </table>
    <p class="jumlah">Menampilkan <?= $no - 1 ?> dari <?= (int)$r['total'] ?> event</p>

<?php elseif ($aksi == 'create' || $aksi == 'edit'): ?>
   
    <h1><?= $aksi == 'create' ? 'Tambah Event' : 'Edit Event' ?></h1>

    <?php if ($error): ?><div class="pesan pesan-error"><?= e($error) ?></div><?php endif; ?>

    <div class="dua-kolom">
        <div class="kiri">
            <form method="post">
                <label>Nama Event</label>
                <input type="text" name="nama" value="<?= e($f['nama']) ?>" placeholder="Contoh: Workshop Laravel" required>

                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?= e($f['tanggal']) ?>" required>

                <label>Lokasi</label>
                <input type="text" name="lokasi" value="<?= e($f['lokasi']) ?>" placeholder="Contoh: Gedung Tokong Nanas" required>

                <label>Kapasitas (orang)</label>
                <input type="number" name="kapasitas" min="1" value="<?= e($f['kapasitas']) ?>" placeholder="Contoh: 100" required>

                <label>Status</label>
                <select name="status">
                    <?php foreach ($STATUS as $s): ?>
                        <option <?= $f['status'] == $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="4" placeholder="Penjelasan singkat tentang event"><?= e($f['deskripsi']) ?></textarea>

                <button class="tombol" type="submit"><?= $aksi == 'create' ? 'Simpan' : 'Simpan Perubahan' ?></button>
                <a class="tombol tombol-abu" href="<?= $aksi == 'create' ? 'index.php' : '?aksi=show&id=' . $id ?>">Batal</a>
            </form>
        </div>
        <div class="kanan">
            <h3>Panduan Pengisian</h3>
            <ul class="catatan">
                <li>Nama event dibuat singkat dan jelas.</li>
                <li>Kapasitas adalah jumlah maksimal peserta.</li>
                <li>Pilih <b>Draft</b> jika event belum siap dibuka.</li>
                <li>Pilih <b>Dibuka</b> agar pendaftaran bisa dimulai.</li>
                <li>Pilih <b>Selesai</b> jika event sudah lewat.</li>
            </ul>
        </div>
    </div>

<?php elseif ($aksi == 'show'): ?>
 
    <h1>Detail Event</h1>

    <div class="kartu-row">
        <div class="kartu"><b><?= (int)$event['kapasitas'] ?></b>Kapasitas</div>
        <div class="kartu"><b><?= date("j M", strtotime($event['tanggal'])) ?></b><?= date("Y", strtotime($event['tanggal'])) ?></div>
        <div class="kartu"><b><?= e($event['status']) ?></b>Status</div>
    </div>

    <table class="tabel-detail">
        <tr><th>Nama Event</th><td><?= e($event['nama']) ?></td></tr>
        <tr><th>Tanggal</th><td><?= tgl($event['tanggal']) ?></td></tr>
        <tr><th>Lokasi</th><td><?= e($event['lokasi']) ?></td></tr>
        <tr><th>Kapasitas</th><td><?= (int)$event['kapasitas'] ?> orang</td></tr>
        <tr><th>Status</th><td><span class="lencana lencana-<?= strtolower($event['status']) ?>"><?= e($event['status']) ?></span></td></tr>
        <tr><th>Deskrips</th><td><?= nl2br(e($event['deskripsi'])) ?></td></tr>
    </table>

    <p>
        <a class="tombol" href="?aksi=edit&id=<?= $id ?>">Edit</a>
        <a class="tombol tombol-gelap" href="#" onclick="hapus(<?= $id ?>); return false;">Hapus Event</a>
        <a class="tombol tombol-abu" href="index.php">Kembali</a>
    </p>

<?php else: ?>
    <p>Halaman tidak ditemukan. <a href="index.php">Kembali</a></p>
<?php endif; ?>

</div>
<div class="footer">&copy; Telkom University &middot; Manajemen Event</div>

<form id="form-hapus" method="post" class="hidden"></form>
<script>
function hapus(id) {
    if (!confirm('Yakin hapus event ini?')) return;
    var f = document.getElementById('form-hapus');
    f.action = '?aksi=delete&id=' + id;
    f.submit();
}
</script>

</body>
</html>
