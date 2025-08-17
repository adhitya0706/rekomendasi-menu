<?php
include 'config/koneksi.php';

// ------------- FILTER -------------
$kategori   = isset($_GET['kategori']) && $_GET['kategori'] !== '' ? $koneksi->real_escape_string($_GET['kategori']) : null;
$max_harga  = isset($_GET['max_harga']) && is_numeric($_GET['max_harga']) ? (int)$_GET['max_harga'] : null;
$min_rating = isset($_GET['min_rating']) && is_numeric($_GET['min_rating']) ? (float)$_GET['min_rating'] : null;

$where = [];
if ($kategori   !== null) $where[] = "kategori = '$kategori'";
if ($max_harga  !== null) $where[] = "harga <= $max_harga";
if ($min_rating !== null) $where[] = "rating >= $min_rating";

$where_sql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// ------------- QUERY & SKOR -------------
$sql    = "SELECT *, (rating * 2 - (harga / 10000)) AS skor FROM menu $where_sql ORDER BY skor DESC LIMIT 10";
$result = $koneksi->query($sql);

$menuLabels = $skorData = $rows = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // fallback kalau waktu_saji kosong
        if (empty($row['waktu_saji']) || $row['waktu_saji'] == 0) {
            $row['waktu_saji'] = ($row['kategori'] === 'minuman') ? 5 : 10;
        }
        $menuLabels[] = $row['nama'];
        $skorData[]    = round($row['skor'], 2);
        $rows[]        = $row;
    }
}

function getMenuImage($nama) {
    $nama = strtolower($nama);
    if (strpos($nama, 'kopi')   !== false) return 'kopi.jpg';
    if (strpos($nama, 'teh')    !== false) return 'teh.jpg';
    if (strpos($nama, 'jus')    !== false) return 'jus.jpg';
    if (strpos($nama, 'mie')    !== false) return 'mie.jpg';
    if (strpos($nama, 'nasi')   !== false) return 'nasi.jpg';
    if (strpos($nama, 'ayam')   !== false) return 'ayam.jpg';
    return 'default.jpg';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Rekomendasi Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Animate.css untuk efek klik -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
    <style>
        body {background:#1f1b18;font-family:'Roboto',sans-serif;color:#f4e9dc;}
        h1,h3,h4{font-family:'Playfair Display',serif;color:#ffcc88;}
        .card{background:#2d2622;border:none;border-radius:15px;transition:transform .3s ease,box-shadow .3s ease;cursor:pointer;}
        .card:hover{transform:scale(1.05);box-shadow:0 8px 20px rgba(255,204,136,.3);}        
        .card img{height:180px;object-fit:cover;border-top-left-radius:15px;border-top-right-radius:15px;transition:filter .3s ease;}
        .card:hover img{filter:brightness(1.1);}        
        .card-title{font-size:1.4rem;color:#ffcc88;}
        .form-label,.card-text{color:#f0e6da;}
        .form-control,.form-select{background-color:#3c342f;border:1px solid #6a5d52;color:#f4e9dc;}
        .btn-primary{background-color:#a5692e;border:none;}
        .btn-secondary{background-color:#6d5744;border:none;}
        .table-dark th,.table-dark td{vertical-align:middle;}
    </style>
</head>
<body>
<div class="container py-4">
    <h1 class="mb-4 text-center">✨ Rekomendasi Menu Kafe Mahasiswa</h1>

    <!-- ---------- FORM FILTER ---------- -->
    <form method="get" class="row g-3 mb-4 p-4 shadow-form bg-dark rounded">
        <div class="col-md-3">
            <label for="kategori" class="form-label">Kategori</label>
            <select name="kategori" id="kategori" class="form-select">
                <option value="">Semua</option>
                <option value="makanan" <?= $kategori==='makanan'? 'selected':'';?>>Makanan</option>
                <option value="minuman" <?= $kategori==='minuman'? 'selected':'';?>>Minuman</option>
            </select>
        </div>
        <div class="col-md-3">
            <label for="max_harga" class="form-label">Harga Maksimum (Rp)</label>
            <input type="number" name="max_harga" id="max_harga" class="form-control" value="<?= htmlspecialchars($_GET['max_harga']??''); ?>" />
        </div>
        <div class="col-md-3">
            <label for="min_rating" class="form-label">Rating Minimal</label>
            <input type="number" step="0.1" name="min_rating" id="min_rating" class="form-control" value="<?= htmlspecialchars($_GET['min_rating']??''); ?>" />
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">🔍 Cari Rekomendasi</button>
        </div>
    </form>

    <!-- ---------- KARTU MENU ---------- -->
    <h3 class="mb-3">🍽️ Top 10 Rekomendasi Menu</h3>
    <div class="row">
        <?php if(!empty($rows)):foreach($rows as $row):?>
        <div class="col-md-4 mb-4">
            <div class="card menu-card animate__animated">
                <img src="images/<?= getMenuImage($row['nama']); ?>" class="card-img-top" alt="menu" />
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['nama']); ?></h5>
                    <p class="card-text">
                        Kategori: <?= htmlspecialchars($row['kategori']); ?><br />
                        Harga: Rp <?= number_format($row['harga'],0,',','.'); ?><br />
                        Rating:
                        <?php $stars=floor($row['rating']);for($i=0;$i<$stars;$i++) echo '<span class="text-warning">★</span>';if($row['rating']-$stars>=0.5) echo '<span class="text-warning">☆</span>'; ?>
                        (<?= $row['rating']; ?>/5)<br />
                        Skor: <strong class="text-warning"><?= number_format($row['skor'],2); ?></strong><br />
                        ⏱️ Waktu Saji: <?= $row['waktu_saji']; ?> menit
                    </p>
                </div>
            </div>
        </div>
        <?php endforeach;else:?>
        <div class="col-12"><div class="alert alert-warning text-center">😔 Tidak ada menu yang cocok.</div></div>
        <?php endif;?>
    </div>

    <!-- ---------- GRAFIK ---------- -->
    <div class="my-5">
        <h4 class="text-center text-warning mb-3">📊 Grafik Skor Heuristik Menu</h4>
        <canvas id="grafikSkor" height="100"></canvas>
    </div>

    <!-- ---------- TABEL DETAIL ---------- -->
    <div class="my-5">
        <h4 class="text-center text-warning mb-3">📋 Tabel Detail Heuristic</h4>
        <div class="table-responsive">
            <table class="table table-dark table-bordered table-striped text-center">
                <thead class="table-warning text-dark">
                    <tr><th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Kalori</th><th>Waktu Saji</th><th>Rating</th><th>Skor</th></tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($rows as $row):?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td>Rp <?= number_format($row['harga'],0,',','.'); ?></td>
                        <td><?= $row['kalori']; ?> kkal</td>
                        <td><?= $row['waktu_saji']; ?> menit</td>
                        <td><?= $row['rating']; ?>/5</td>
                        <td><strong><?= number_format($row['skor'],2); ?></strong></td>
                    </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center"><a href="index.php" class="btn btn-secondary px-4 py-2">⬅️ Kembali ke Menu Utama</a></div>
</div>

<!-- ---------- SCRIPT CHART ---------- -->
<script>
const ctx=document.getElementById('grafikSkor').getContext('2d');
const gradient=ctx.createLinearGradient(0,0,0,400);
gradient.addColorStop(0,'rgba(255,215,100,0.9)');
gradient.addColorStop(1,'rgba(255,160,50,0.6)');
new Chart(ctx,{type:'bar',data:{labels:<?= json_encode($menuLabels); ?>,datasets:[{label:'Skor Heuristik',data:<?= json_encode($skorData); ?>,backgroundColor:gradient,borderColor:'rgba(255,180,50,1)',borderWidth:1,borderRadius:8,barThickness:40}]},options:{responsive:true,plugins:{title:{display:true,text:'Grafik Skor Heuristik Menu',color:'#ffcc88',font:{size:20}},tooltip:{callbacks:{label:ctx=>'Skor: '+ctx.parsed.y},backgroundColor:'#2d2622',titleColor:'#ffcc88',bodyColor:'#f4e9dc',borderColor:'#ffcc88',borderWidth:1},legend:{display:false},datalabels:{anchor:'end',align:'end',color:'#fff4d4',font:{weight:'bold',size:12},formatter:v=>v.toFixed(2)}},scales:{y:{beginAtZero:true,title:{display:true,text:'Nilai Skor Heuristik',color:'#ffcc88'},ticks:{color:'#f4e9dc'},grid:{color:'#3e352d'}},x:{title:{display:true,text:'Nama Menu',color:'#ffcc88'},ticks:{color:'#f4e9dc',maxRotation:45,minRotation:45},grid:{color:'#3e352d'}}},},plugins:[ChartDataLabels]});

// ---------- EFEK KLIK ----------
document.querySelectorAll('.menu-card').forEach(card => {
    card.addEventListener('click', () => {
        card.classList.remove('animate__pulse');
        void card.offsetWidth;
        card.classList.add('animate__pulse');
    });
});
</script>
</body>
</html>
