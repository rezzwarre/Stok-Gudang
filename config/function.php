<?php
$conn = mysqli_connect("localhost", "root", "", "stok-gudang1");

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;

    }
    return $rows;
}


function tambah($data) {
    global $conn;

    $nama_barang = htmlspecialchars($data["nama_barang"]);
    $stok = htmlspecialchars($data["stok"]);
    $satuan = htmlspecialchars($data["satuan"]);
    $id_kategori = htmlspecialchars($data["id_kategori"]);

    $query = "INSERT INTO barang (nama_barang, stok, satuan, id_kategori)
              VALUES ('$nama_barang', '$stok', '$satuan', '$id_kategori')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

function ubah($data){
    global $conn;
    $id = $data["id_barang"];
    $nama_barang = htmlspecialchars($data["nama_barang"]);
    $stok = htmlspecialchars($data["stok"]);
    $satuan = htmlspecialchars($data["satuan"]);
    $id_kategori = htmlspecialchars($data["id_kategori"]);

    $query = "UPDATE barang SET
                nama_barang = '$nama_barang',
                stok = '$stok',
                satuan = '$satuan',
                id_kategori = '$id_kategori'
              WHERE id_barang = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);

}

function hapus($id){
    global $conn;
    mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id");
    return mysqli_affected_rows($conn);
}

?>
