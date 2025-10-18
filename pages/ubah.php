<?php
require '../config/function.php';
$id = $_GET['id'];
$barang = query("SELECT * FROM barang WHERE id_barang = $id")[0];
$kategori = query("SELECT * FROM kategori");

if (isset($_POST["submit"])) {
    if (ubah($_POST) > 0) {
        echo "
            <script>
                alert('Data berhasil diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    } else {
        echo "
            <script>
                alert('Data gagal diubah!');
                document.location.href = 'index.php';
            </script>
        ";
    }
}

?>

<?php include '../includes/header.php';  ?>

    <div class="max-w-lg mx-auto mt-10 bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
        <h1 class="text-2xl font-semibold text-center mb-6 text-blue-600">Ubah Data Barang</h1>

        <form action="" method="post" class="space-y-5">
            <input type="hidden" name="id_barang" value="<?= $barang["id_barang"]; ?>">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Barang</label>
                <input type="text" name="nama_barang" required value="<?= $barang["nama_barang"]; ?>"
                    class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Stok</label>
                <input type="number" name="stok" min="0" required value="<?= $barang["stok"]; ?>"
                    class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Satuan</label>
                <input type="text" name="satuan" required value="<?= $barang["satuan"]; ?>"
                    class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="id_kategori" required
                    class="mt-1 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400 outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategori as $k) : ?>
                        <option value="<?= $k["id_kategori"]; ?>" <?= ($barang["id_kategori"] == $k["id_kategori"]) ? 'selected' : ''; ?>>
                            <?= $k["nama_kategori"]; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="index.php" class="text-sm text-gray-600 hover:text-gray-900">&larr; Kembali</a>
                <button type="submit" name="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

