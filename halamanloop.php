<?php
session_start();

// Koneksi ke database
$koneksi = mysqli_connect("localhost", "root", "", "ursa_event");
if (!$koneksi) {
    die("Error Koneksi: " . mysqli_connect_errno() . " - " . mysqli_connect_error());
}

$results_per_page = 10;

if (!isset($_GET['page'])) {
    $page = 1;
} else {
    $page = (int)$_GET['page'];
}

$start_from = ($page - 1) * $results_per_page;

$sql = "SELECT * FROM tiket LIMIT $start_from, $results_per_page";
$result = $koneksi->query($sql);

$count_sql = "SELECT COUNT(*) as total FROM tiket";
$count_result = $koneksi->query($count_sql);
$row_count = $count_result->fetch_assoc();
$total_records = $row_count['total'];
$total_pages = ceil($total_records / $results_per_page);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Halaman Loop Tiket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f4f6;
      margin: 0;
      padding: 20px;
    }

    h1 {
      margin-bottom: 20px;
      color: #1f2937;
      font-size: 22px;
    }

    .tickets-list {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .ticket {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 16px;
      overflow-x: auto;
    }

    .ticket-body {
      display: flex;
      gap: 24px;
      min-width: max-content;
    }

    .detail {
      display: flex;
      flex-direction: column;
      min-width: 150px;
    }

    .detail .label {
      font-size: 13px;
      color: #6b7280;
      margin-bottom: 4px;
    }

    .detail .value {
      font-size: 15px;
      font-weight: 600;
      color: #111827;
    }

    /* Pagination container */
    .pagination {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .pagination a {
      display: inline-block;
      padding: 8px 14px;
      background: #2563eb;
      color: #fff;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
    }
    .pagination a:hover {
      background: #1e40af;
    }
    .pagination .disabled {
      background: #9ca3af;
      pointer-events: none;
    }
  </style>
</head>
<body>
  <h1>Daftar Tiket</h1>
  <div class="tickets-list">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="ticket">
        <div class="ticket-body">
          <div class="detail">
            <div class="label">ID</div>
            <div class="value"><?= $row['Id_ticket'] ?></div>
          </div>
          <div class="detail">
            <div class="label">Jenis</div>
            <div class="value"><?= $row['jenis'] ?></div>
          </div>
          <div class="detail">
            <div class="label">Harga</div>
            <div class="value">Rp <?= number_format($row['harga'],0,",",".") ?></div>
          </div>
          <div class="detail">
            <div class="label">Jumlah</div>
            <div class="value"><?= $row['jumlah'] ?></div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <!-- Tombol Back & Next -->
  <div class="pagination">
    <div>
      <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>">&laquo; Back</a>
      <?php else: ?>
        <a class="disabled">&laquo; Back</a>
      <?php endif; ?>
    </div>
    <div>
      <?php if ($page < $total_pages): ?>
        <a href="?page=<?= $page + 1 ?>">Next &raquo;</a>
      <?php else: ?>
        <a class="disabled">Next &raquo;</a>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>