<?php
require_once 'config/koneksi.php';

/* ================= FILTER ================= */
$cari = $_GET['cari'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';

$query = "SELECT * FROM tb_absensi WHERE 1";

if ($cari !== '') {
    $query .= " AND nama_siswa LIKE '%$cari%'";
}

if ($tanggal !== '') {
    $query .= " AND tanggal='$tanggal'";
}

$query .= " ORDER BY id DESC";

$result = $conn->query($query);

/* ================= STATISTIK ================= */
$total = $conn->query("SELECT COUNT(*) AS total FROM tb_absensi")->fetch_assoc()['total'];

$hadir = $conn->query("SELECT COUNT(*) AS total FROM tb_absensi WHERE status='Hadir'")->fetch_assoc()['total'];

$izin = $conn->query("SELECT COUNT(*) AS total FROM tb_absensi WHERE status='Izin'")->fetch_assoc()['total'];

$sakit = $conn->query("SELECT COUNT(*) AS total FROM tb_absensi WHERE status='Sakit'")->fetch_assoc()['total'];

$alpha = $conn->query("SELECT COUNT(*) AS total FROM tb_absensi WHERE status='Alpha'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Absensi Siswa</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* ================= GLOBAL ================= */
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#667eea,#764ba2);
    padding: 20px;
    margin: 0;
}

.container{
    background: #fff;
    padding: 25px;
    border-radius: 20px;
}

/* ================= HEADER ================= */
.header{
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.btn-tambah{
    background: #28a745;
    color: white;
    padding: 10px 15px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

/* ================= CARD ================= */
.card-container{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(180px,1fr));
    gap: 15px;
    margin: 20px 0;
}

.card{
    color: white;
    padding: 20px;
    border-radius: 15px;
}

.card h1{
    margin-top: 10px;
}

.biru{ background:#4e73df; }
.hijau{ background:#1cc88a; }
.kuning{ background:#f6c23e; }
.merah{ background:#e74a3b; }
.hitam{ background:#343a40; }

/* ================= FILTER ================= */
.filter{
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.filter input,
.filter button{
    padding: 10px;
}

/* ================= CHART KANAN KIRI ================= */
.chart-row{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin: 30px 0;
}

.chart-box{
    background: #fff;
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

canvas{
    width: 100% !important;
    height: 280px !important;
}

/* HP */
@media(max-width:768px){
    .chart-row{
        grid-template-columns: 1fr;
    }
}

/* ================= TABLE ================= */
table{
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th{
    background: #667eea;
    color: white;
    padding: 12px;
}

td{
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #eee;
}

tr:nth-child(even){
    background: #f7f7ff;
}

/* ================= STATUS ================= */
.status{
    padding: 5px 12px;
    border-radius: 20px;
    color: white;
    font-size: 13px;
}

.hadir{ background:#28a745; }
.izin{ background:#ffc107; color:black; }
.sakit{ background:#17a2b8; }
.alpha{ background:#dc3545; }

/* ================= BUTTON ================= */
.btn{
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
}

.edit{ background:#ffc107; color:black; }
.hapus{ background:#dc3545; color:white; }

</style>

</head>

<body>

<div class="container">

    <!-- ================= HEADER ================= -->
    <div class="header">
        <h2>📋 Dashboard Absensi Siswa</h2>

        <a href="tambah.php" class="btn-tambah">
            + Tambah Siswa
        </a>
    </div>

    <!-- ================= CARD ================= -->
    <div class="card-container">

        <div class="card biru">Total Data <h1><?= $total ?></h1></div>
        <div class="card hijau">Hadir <h1><?= $hadir ?></h1></div>
        <div class="card kuning">Izin <h1><?= $izin ?></h1></div>
        <div class="card merah">Sakit <h1><?= $sakit ?></h1></div>
        <div class="card hitam">Alpha <h1><?= $alpha ?></h1></div>

    </div>

    <!-- ================= CHART ================= -->
    <div class="chart-row">

        <div class="chart-box">
            <canvas id="pieChart"></canvas>
        </div>

        <div class="chart-box">
            <canvas id="barChart"></canvas>
        </div>

    </div>

    <!-- ================= FILTER ================= -->
    <form method="GET" class="filter">
        <input type="text" name="cari" placeholder="Cari nama..." value="<?= $cari ?>">
        <input type="date" name="tanggal" value="<?= $tanggal ?>">
        <button type="submit">Cari</button>
    </form>

    <!-- ================= TABLE ================= -->
    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $status = strtolower($row['status']);
        ?>

        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_siswa'] ?></td>
            <td><?= $row['kelas'] ?></td>
            <td><?= $row['tanggal'] ?></td>

            <td>
                <span class="status <?= $status ?>">
                    <?= $row['status'] ?>
                </span>
            </td>

            <td>
                <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a class="btn hapus" href="hapus.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>

        <?php endwhile; else: ?>

        <tr>
            <td colspan="6">Data tidak ditemukan</td>
        </tr>

        <?php endif; ?>

    </table>

</div>

<!-- ================= CHART JS ================= -->
<script>

const labels = ['Hadir', 'Izin', 'Sakit', 'Alpha'];
const data = [
    <?= $hadir ?>,
    <?= $izin ?>,
    <?= $sakit ?>,
    <?= $alpha ?>
];

/* ================= PIE CHART (ANIMASI HALUS) ================= */
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: ['#2ecc71','#f1c40f','#3498db','#e74c3c'],
            borderColor: '#fff',
            borderWidth: 3,
            hoverOffset: 20
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '60%',
        animation: {
            animateRotate: true,
            animateScale: true,
            duration: 1800,
            easing: 'easeOutQuart'
        },
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true
                }
            },
            title: {
                display: true,
                text: 'Grafik Absensi Siswa'
            }
        }
    }
});

/* ================= BAR CHART ================= */
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Jumlah Siswa',
            data: data,
            backgroundColor: ['#28a745','#ffc107','#17a2b8','#dc3545']
        }]
    }
});

</script>

</body>
</html>