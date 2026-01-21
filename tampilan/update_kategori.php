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
        $error = "Kolom di loker ini sudah memiliki kategori!";
    } else {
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