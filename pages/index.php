<?php
require '../config/function.php';

// --- Konfigurasi ---
$limit = 10; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Ambil kata kunci pencarian (GET agar pagination tetap berfungsi)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";

// --- Hitung total data ---
if ($keyword) {
    $result = $conn->query("
        SELECT COUNT(*) AS total 
        FROM barang b 
        JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE b.nama_barang LIKE '%$keyword%'
           OR b.satuan LIKE '%$keyword%'
           OR k.nama_kategori LIKE '%$keyword%'
    ");
} else {
    $result = $conn->query("SELECT COUNT(*) AS total FROM barang");
}

$row = $result->fetch_assoc();
$total_data = $row['total'];
$total_pages = ceil($total_data / $limit);

// --- Ambil data barang ---
$query = "
    SELECT b.*, k.nama_kategori 
    FROM barang b 
    JOIN kategori k ON b.id_kategori = k.id_kategori
";

if ($keyword) {
    $query .= "
        WHERE b.nama_barang LIKE '%$keyword%'
           OR b.satuan LIKE '%$keyword%'
           OR k.nama_kategori LIKE '%$keyword%'
    ";
}

$query .= " LIMIT $start, $limit";

$barang = query($query);

// --- Range pagination ---
$range = 2;
$start_page = max(1, $page - $range);
$end_page = min($total_pages, $page + $range);
?>

<?php include '../includes/header.php';  ?>

  <div class="space-y-6 m-10">
    <h1 class="text-3xl font-bold text-blue-600 mb-6">Data Stok Barang Gudang</h1>

    <!-- Tombol Tambah -->
    <div class="flex justify-between items-center">
      <a href="tambah.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">+ Tambah Barang</a>

      <!-- Form Pencarian -->
      <form action="" method="get" class="flex items-center">
        <input 
          type="text" 
          name="keyword" 
          value="<?= htmlspecialchars($keyword) ?>"
          placeholder="Cari barang / kategori..."
          class="border rounded-l px-3 py-2 focus:outline-none focus:ring-1 focus:ring-blue-400"
        >
        <button 
          type="submit" 
          class="bg-blue-600 text-white px-4 py-2 rounded-r hover:bg-blue-700 transition">
          Cari
        </button>
      </form>
    </div>

    <!-- Tabel -->
    <div class="overflow-x-auto">
      <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-blue-100 text-blue-700">
          <tr>
            <th class="border px-4 py-2">No</th>
            <th class="border px-4 py-2">Aksi</th>
            <th class="border px-4 py-2">Nama Barang</th>
            <th class="border px-4 py-2">Stok</th>
            <th class="border px-4 py-2">Satuan</th>
            <th class="border px-4 py-2">Kategori</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($barang) > 0): ?>
            <?php $no = $start + 1; ?>
            <?php foreach ($barang as $row): ?>
              <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2 text-center"><?= $no++; ?></td>
                <td class="border px-4 py-2 text-center">
                  <a href="ubah.php?id=<?= $row['id_barang']; ?>" class="text-blue-600 hover:underline">Ubah</a> |
                  <a href="hapus.php?id=<?= $row['id_barang']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
                <td class="border px-4 py-2"><?= $row['nama_barang']; ?></td>
                <td class="border px-4 py-2 text-center"><?= $row['stok']; ?></td>
                <td class="border px-4 py-2 text-center"><?= $row['satuan']; ?></td>
                <td class="border px-4 py-2"><?= $row['nama_kategori']; ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-gray-500">Data tidak ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- PAGINATION -->
    <div class="flex justify-center items-center mt-5 space-x-1 text-sm">
      <?php 
      $baseUrl = "?keyword=$keyword&page="; 
      ?>

      <?php if ($page > 1): ?>
        <a href="<?= $baseUrl ?>1" class="px-3 py-1 border rounded hover:bg-gray-200">&laquo;</a>
      <?php endif; ?>

      <?php if ($start_page > 1): ?>
        <a href="<?= $baseUrl ?>1" class="px-3 py-1 border rounded hover:bg-gray-200">1</a>
        <?php if ($start_page > 2): ?>
          <span class="px-2">...</span>
        <?php endif; ?>
      <?php endif; ?>

      <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
        <?php if ($i == $page): ?>
          <span class="px-3 py-1 bg-blue-500 text-white border rounded"><?= $i; ?></span>
        <?php else: ?>
          <a href="<?= $baseUrl . $i ?>" class="px-3 py-1 border rounded hover:bg-gray-200"><?= $i; ?></a>
        <?php endif; ?>
      <?php endfor; ?>

      <?php if ($end_page < $total_pages): ?>
        <?php if ($end_page < $total_pages - 1): ?>
          <span class="px-2">...</span>
        <?php endif; ?>
        <a href="<?= $baseUrl . $total_pages ?>" class="px-3 py-1 border rounded hover:bg-gray-200"><?= $total_pages; ?></a>
      <?php endif; ?>

      <?php if ($page < $total_pages): ?>
        <a href="<?= $baseUrl . $total_pages ?>" class="px-3 py-1 border rounded hover:bg-gray-200">&raquo;</a>
      <?php endif; ?>
    </div>

  </div>

<?php require '../includes/footer.php'; ?>
