<?php
include '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $loker_number = clean_input($_POST['loker_number']);
    $kolom_number = clean_input($_POST['kolom_number']);
    $nama_kategori = clean_input($_POST['nama_kategori']);
    
    // Cek apakah loker dan kolom sudah ada
    $check_query = "SELECT id FROM workshop_kategori WHERE loker_number = '$loker_number' AND kolom_number = '$kolom_number'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Jika sudah ada, update kategori yang ada
        $row = mysqli_fetch_assoc($check_result);
        $update_query = "UPDATE workshop_kategori SET nama_kategori = '$nama_kategori' WHERE id = '{$row['id']}'";
        
        if (mysqli_query($conn, $update_query)) {
            $success = "Kategori berhasil diperbarui!";
        } else {
            $error = "Gagal memperbarui kategori: " . mysqli_error($conn);
        }
    } else {
        // Jika belum ada, tambah kategori baru
        $insert_query = "INSERT INTO workshop_kategori (loker_number, kolom_number, nama_kategori) 
                        VALUES ('$loker_number', '$kolom_number', '$nama_kategori')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = "Kategori baru berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan kategori: " . mysqli_error($conn);
        }
    }
    
    // Kembali ke halaman workshop
    header("Location: workshop.php");
    exit();
}
?>