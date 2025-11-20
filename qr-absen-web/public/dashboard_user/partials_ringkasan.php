<?php
require_once __DIR__ . '/../../db.php';
$pdo = get_pdo();
$tanggal = date('Y-m-d');

// Hitung ringkasan absensi hari ini
$ringkasan = ['Masuk' => 0, 'Izin' => 0, 'Alpha' => 0];
$stmt = $pdo->prepare("SELECT status, COUNT(*) jml FROM absensi WHERE tanggal = ? GROUP BY status");
$stmt->execute([$tanggal]);
foreach ($stmt as $row) {
    $ringkasan[$row['status']] = intval($row['jml']);
}

// Kalau request AJAX → kembalikan JSON
if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    header('Content-Type: application/json');
    echo json_encode(['ringkasan' => $ringkasan, 'tanggal' => $tanggal]);
    exit;
}
?>

<!-- Ringkasan Absensi -->
<div class="card shadow-sm">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0"><i class="fas fa-clipboard-list"></i> Ringkasan Absensi Hari Ini (<?= htmlspecialchars($tanggal) ?>)</h5>
  </div>
  <div class="card-body">
    <div class="row text-center">
      <div class="col-md-4 mb-3">
        <div class="small-box bg-success animate-box">
          <div class="inner">
            <h2 id="masuk-count"><?= $ringkasan['Masuk'] ?? 0 ?></h2>
            <p>Masuk</p>
          </div>
          <div class="icon"><i class="fas fa-door-open"></i></div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="small-box bg-warning animate-box">
          <div class="inner">
            <h2 id="izin-count"><?= $ringkasan['Izin'] ?? 0 ?></h2>
            <p>Izin</p>
          </div>
          <div class="icon"><i class="fas fa-user-clock"></i></div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="small-box bg-danger animate-box">
          <div class="inner">
            <h2 id="alpha-count"><?= $ringkasan['Alpha'] ?? 0 ?></h2>
            <p>Alpha</p>
          </div>
          <div class="icon"><i class="fas fa-user-times"></i></div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .small-box {
    position: relative;
    padding: 15px;
    border-radius: 12px;
    color: #fff;
    transition: transform 0.3s ease-in-out;
  }
  .small-box:hover {
    transform: translateY(-5px) scale(1.03);
  }
  .small-box .inner h2 {
    font-weight: bold;
    font-size: 2.2rem;
    margin: 0;
    transition: all 0.3s ease-in-out;
  }
  .small-box .icon {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 40px;
    opacity: 0.2;
  }

  /* animasi slide up */
  .update-anim {
    animation: slideUpFade 0.5s ease-in-out;
  }
  @keyframes slideUpFade {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
  }
</style>

<script>
function animateValue(id, start, end, duration) {
  const obj = document.getElementById(id);
  if (!obj) return;
  let startTimestamp = null;
  const step = (timestamp) => {
    if (!startTimestamp) startTimestamp = timestamp;
    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
    obj.innerText = Math.floor(progress * (end - start) + start);
    if (progress < 1) {
      window.requestAnimationFrame(step);
    }
  };
  window.requestAnimationFrame(step);

  // Tambah animasi slide-up
  obj.classList.add("update-anim");
  setTimeout(() => obj.classList.remove("update-anim"), 500);
}

// Auto refresh tiap 5 detik
setInterval(() => {
  fetch("partials_ringkasan.php?ajax=1")
    .then(res => res.json())
    .then(data => {
      animateValue("masuk-count", parseInt(document.getElementById("masuk-count").innerText), data.ringkasan.Masuk, 800);
      animateValue("izin-count", parseInt(document.getElementById("izin-count").innerText), data.ringkasan.Izin, 800);
      animateValue("alpha-count", parseInt(document.getElementById("alpha-count").innerText), data.ringkasan.Alpha, 800);
    })
    .catch(err => console.error(err));
}, 5000);
</script>
