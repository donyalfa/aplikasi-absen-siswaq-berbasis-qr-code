<?php
require_once __DIR__.'/../../db.php';
require_once __DIR__.'/../../auth.php';
require_login();
$pdo = get_pdo();
$perPage = 12;

// --- API JSON untuk semua siswa ---
if(isset($_GET['action']) && $_GET['action']=='get_all_siswa'){
    header('Content-Type: application/json');
    $allSiswa = $pdo->query("SELECT nis, nama, kelas FROM siswa WHERE aktif=1 ORDER BY kelas,nama")->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($allSiswa);
    exit;
}

// --- Pagination ---
$page = isset($_GET['page']) ? max(1,intval($_GET['page'])) : 1;
$totalSiswa = $pdo->query("SELECT COUNT(*) FROM siswa WHERE aktif=1")->fetchColumn();
$totalPages = ceil($totalSiswa / $perPage);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE aktif=1 ORDER BY kelas,nama LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit',$perPage,PDO::PARAM_INT);
$stmt->bindValue(':offset',$offset,PDO::PARAM_INT);
$stmt->execute();
$siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>QR & Import Siswa - QR Absen</title>

<!-- CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
body{background:#f5f6fa;}
.qr-card{width:200px;border-radius:12px;background:#fff;padding:12px;margin:8px;box-shadow:0 4px 12px rgba(0,0,0,0.08);text-align:center;transition:.2s;}
.qr-card:hover{transform:translateY(-4px);box-shadow:0 6px 14px rgba(0,0,0,0.12);}
.qr-box{width:150px;height:150px;margin:0 auto;}
#importModal .import-box{background:#fff;border-radius:12px;padding:25px;box-shadow:0 6px 16px rgba(0,0,0,0.08);}
.progress{height:20px;display:none;margin-bottom:15px;}
</style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

<?php include __DIR__.'/partials_nav_admin.php'; ?>
<?php include __DIR__.'/partials_sidebar_admin.php'; ?>

<div class="content-wrapper p-4">

  <!-- Tombol Export & Import -->
  <div class="d-flex justify-content-between mb-3">
    <div>
      <button class="btn btn-success" id="btnExportPage"><i class="fas fa-download"></i> Export QR Halaman Ini</button>
      <button class="btn btn-warning" id="btnExportAll"><i class="fas fa-file-pdf"></i> Export Semua QR ke PDF</button>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal"><i class="fas fa-file-import"></i> Import</button>
  </div>

  <!-- QR Container -->
  <div id="qr-container" class="d-flex flex-wrap justify-content-start">
    <?php foreach($siswa as $s): $id='qr_'.$s['id_siswa']; ?>
      <div class="qr-card">
        <div class="fw-bold mb-1"><?= htmlspecialchars($s['nama']) ?></div>
        <div class="text-secondary small mb-2"><?= htmlspecialchars($s['kelas']) ?> • NIS: <?= htmlspecialchars($s['nis']) ?></div>
        <div id="<?= $id ?>" class="qr-box"></div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Pagination -->
  <nav>
    <ul class="pagination justify-content-center mt-4">
      <?php for($i=1;$i<=$totalPages;$i++): ?>
        <li class="page-item <?= $i==$page?'active':'' ?>">
          <a class="page-link page-btn" href="#" data-page="<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content import-box">
      <h5 class="fw-bold text-center mb-3">📤 Unggah File Excel</h5>
      <p class="text-muted text-center">Format: NIS | Nama | Kelas</p>
      <form id="importForm" enctype="multipart/form-data">
        <div class="mb-3">
          <input type="file" name="excel_file" id="excel_file" class="form-control" accept=".xls,.xlsx" required>
        </div>
        <div class="progress">
          <div id="progressBar" class="progress-bar" style="width:0%;">0%</div>
        </div>
        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-success">Import Sekarang</button>
        </div>
      </form>
      <div id="previewTable"></div>
    </div>
  </div>
</div>

</div>

<!-- JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
// Generate QR
function generateQR(){
  $('.qr-card').each(function(){
    const qrEl = $(this).find('.qr-box')[0];
    const nis = $(this).find('.text-secondary').text().split('• NIS: ')[1];
    if(qrEl && !qrEl.hasChildNodes()){
      new QRCode(qrEl,{text:nis,width:150,height:150});
    }
  });
}
generateQR();

// Export QR halaman ini
$('#btnExportPage').click(()=>{
  $('.qr-card').each(function(){
    let canvas = $(this).find('canvas')[0];
    if(canvas){
      let link = document.createElement('a');
      let nama = $(this).find('.fw-bold').text().replace(/\s+/g,'_');
      link.href = canvas.toDataURL("image/png");
      link.download = nama+".png";
      link.click();
    }
  });
  toastr.success("Semua QR halaman ini telah diunduh.");
});

// Export semua QR ke PDF
// Export semua QR ke PDF versi grid rapi
$('#btnExportAll').click(async ()=>{
  toastr.info("Menyiapkan PDF...");
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF();
  const pageHeight = pdf.internal.pageSize.height;
  const pageWidth = pdf.internal.pageSize.width;
  const margin = 10;
  const qrSize = 50; // ukuran QR
  const gapX = 20;
  const gapY = 40;
  const colPerRow = 2; // 2 QR per baris
  let x = margin;
  let y = margin;
  let colCount = 0;

  const siswaData = await $.getJSON('?action=get_all_siswa');

  for(let i=0;i<siswaData.length;i++){
    const s = siswaData[i];
    const div = document.createElement('div'); div.style.display='none'; document.body.appendChild(div);
    new QRCode(div,{text:s.nis,width:qrSize,height:qrSize});
    const canvas = div.querySelector('canvas');
    if(canvas){
      const imgData = canvas.toDataURL('image/png');
      pdf.addImage(imgData,'PNG',x,y,qrSize,qrSize);
      pdf.text(s.nama+' | '+s.kelas+' | NIS:'+s.nis,x,y+qrSize+5);
      colCount++;
      if(colCount >= colPerRow){
        colCount=0;
        x = margin;
        y += qrSize + gapY+20;
      } else {
        x += qrSize + gapX+20;
      }
      if(y + qrSize + gapY > pageHeight){
        pdf.addPage();
        x = margin;
        y = margin;
        colCount=0;
      }
    }
    div.remove();
  }
  pdf.save('QR_All_Siswa_Grid.pdf');
  toastr.success("PDF berhasil dibuat dengan layout grid!");
});

// AJAX Pagination
function loadPage(p){
  $.get('?page='+p,function(data){
    let html = $(data).find('#qr-container').html();
    let pagination = $(data).find('.pagination').html();
    $('#qr-container').html(html);
    $('.pagination').html(pagination);
    generateQR();
  });
}

$(document).on('click','.page-btn',function(e){
  e.preventDefault();
  let p = $(this).data('page');
  loadPage(p);
});

// Preview Excel
$('#excel_file').on('change', function(e){
  let file = e.target.files[0]; if(!file) return;
  let reader = new FileReader();
  reader.onload = function(e){
    let data = new Uint8Array(e.target.result);
    let workbook = XLSX.read(data,{type:"array"});
    let html = "";
    workbook.SheetNames.forEach(sheet=>{
      html += "<h5>"+sheet+"</h5>"+XLSX.utils.sheet_to_html(workbook.Sheets[sheet]);
    });
    $('#previewTable').html(html);
  };
  reader.readAsArrayBuffer(file);
});

// Import via AJAX
$('#importForm').on('submit',function(e){
  e.preventDefault();
  let formData = new FormData(this);
  $('.progress').show();
  $('#progressBar').width('0%').text('0%');
  $.ajax({
    url:'../api/proses_import.php',
    type:'POST',
    data:formData,
    contentType:false,
    processData:false,
    xhr:function(){
      let xhr = new window.XMLHttpRequest();
      xhr.upload.addEventListener('progress', function(evt){
        if(evt.lengthComputable){
          let percent = Math.round((evt.loaded/evt.total)*100);
          $('#progressBar').width(percent+'%').text(percent+'%');
        }
      });
      return xhr;
    },
    success:function(res){
      let r = typeof res==='string'?JSON.parse(res):res;
      toastr.options={closeButton:true,progressBar:true,positionClass:"toast-top-right",timeOut:4000};
      if(r.status==='success'){
        toastr.success(r.message);
        $('#previewTable').html('');
        $('#excel_file').val('');
        loadPage(1);
        $('#importModal').modal('hide');
      } else toastr.error(r.message);
      $('#progressBar').width('0%').text('0%');
    },
    error:function(){toastr.error('Terjadi kesalahan');$('#progressBar').width('0%').text('0%');}
  });
});
</script>
</body>
</html>
