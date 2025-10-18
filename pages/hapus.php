<?php

require '../config/function.php';
$id = $_GET['id'];
if( hapus ($id) > 0){
    echo "s
        <script>
            alert('Data berhasil dihapus!');
            document.location.href = 'index.php';
        </script>
        ";
} else {
    echo "<script>
            alert('Data Gagal dihapus!');
            document.location.href = 'index.php';
        </script>";

}

?>