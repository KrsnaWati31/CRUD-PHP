
<?php

require_once __DIR__ . '/database.php';

function create_barang($data)
{
    global $db;

    $nama = htmlspecialchars($data['nama']);
    $jumlah = (int)$data['jumlah'];
    $harga = (int)$data['harga'];

    // Menambahkan data barang
    $query = "INSERT INTO `data barang` (nama, jumlah, harga, tanggal)
              VALUES ('$nama', '$jumlah', '$harga', NOW())";

    if (!mysqli_query($db, $query)) {
        die("Gagal menambahkan barang: " . mysqli_error($db));
    }

    // Mengambil ID barang yang baru ditambahkan
    $id_barang = mysqli_insert_id($db);

    // Membuat kode barcode
    $bracode = 'BRG' . str_pad((string)$id_barang, 12, '0', STR_PAD_LEFT);

    // Menyimpan kode barcode ke database
    $query_barcode = "UPDATE `data barang`
                      SET bracode = '$bracode'
                      WHERE id_barang = $id_barang";

    if (!mysqli_query($db, $query_barcode)) {
        die("Gagal menyimpan barcode: " . mysqli_error($db));
    }

    return 1;
}

function select($id_barang)
{
    global $db;

    $query = "SELECT * FROM `data barang` WHERE id_barang = $id_barang";

    $result = mysqli_query($db, $query);

    if (!$result) {
        die("Query gagal: " . mysqli_error($db));
    }

    return mysqli_fetch_assoc($result);
}

function update_barang($data)
{
    global $db;

    $id_barang = (int)$data['id_barang'];
    $nama = htmlspecialchars($data['nama']);
    $jumlah = (int)$data['jumlah'];
    $harga = (int)$data['harga'];

    $query = "UPDATE `data barang` SET
              nama = '$nama',
              jumlah = $jumlah,
              harga = $harga
              WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
