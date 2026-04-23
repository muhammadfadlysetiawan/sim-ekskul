<?php
include 'koneksi.php';


$tahun = $_GET['tahun_ajaran'] ?? '';
$semester = $_GET['semester'] ?? '';
?>

<h2>Laporan Jumlah Pendaftar per Ekskul</h2>

<form method="GET">
    Tahun Ajaran: <input type="text" name="tahun_ajaran" required value="<?= $tahun ?>">
    Semester:
    <select name="semester" required>
        <option value="">Pilih</option>
        <option value="Ganjil" <?= $semester == 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
        <option value="Genap" <?= $semester == 'Genap' ? 'selected' : '' ?>>Genap</option>
    </select>
    <button type="submit">Tampilkan</button>
</form>

<?php if ($tahun && $semester): ?>
    <?php
    $query = "SELECT e.nama_ekskul, COUNT(a.id_anggota) as total 
              FROM anggota_ekskul a 
              JOIN ekskul e ON a.id_ekskul = e.id_ekskul 
              WHERE a.tahun_ajaran = '$tahun' AND a.semester = '$semester' 
              GROUP BY a.id_ekskul";

    $result = mysqli_query($koneksi, $query);

    $labels = [];
    $jumlah = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $labels[] = $row['nama_ekskul'];
        $jumlah[] = $row['total'];
        $data[] = $row;
    }
    ?>

    <h3>Rekap Tahun Ajaran <?= $tahun ?> Semester <?= $semester ?></h3>
    <table border="1" cellpadding="8" id="tabelLaporan">
        <tr>
            <th>No</th>
            <th>Nama Ekskul</th>
            <th>Jumlah Pendaftar</th>
        </tr>
        <?php
        $no = 1;
        foreach ($data as $row):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama_ekskul'] ?></td>
                <td><?= $row['total'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <br>

    <button onclick="cetakPDF()">Cetak PDF</button>
    <button onclick="exportExcel()">Export Excel</button>

    <br><br>

    <canvas id="grafikEkskul" width="600" height="300"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('grafikEkskul').getContext('2d');
        const grafik = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labels); ?>,
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: <?= json_encode($jumlah); ?>,
                    backgroundColor: 'rgba(75, 192, 192, 0.6)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Jumlah Siswa' }
                    },
                    x: {
                        title: { display: true, text: 'Nama Ekskul' }
                    }
                }
            }
        });

        function cetakPDF() {
            const printWindow = window.open('', '_blank');
            printWindow.document.write('<html><head><title>Cetak Laporan</title></head><body>');
            printWindow.document.write(document.getElementById('tabelLaporan').outerHTML);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }

        function exportExcel() {
            const table = document.getElementById("tabelLaporan");
            const html = table.outerHTML;
            const blob = new Blob(["\ufeff", html], { type: "application/vnd.ms-excel" });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = "laporan_ekskul.xls";
            a.click();
        }
    </script>
<?php endif; ?>
