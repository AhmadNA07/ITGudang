<?php
include '../db/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $loker_number = clean_input($_POST['loker_number']);
    $kolom_number = clean_input($_POST['kolom_number']);
    $nama_kategori = clean_input($_POST['nama_kategori']);
    
    // Cek apakah lokasi sudah digunakan
    $check_query = "SELECT * FROM gudang_kategori WHERE loker_number = '$loker_number' AND kolom_number = '$kolom_number'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        $error_msg = "Loker $loker_number Kolom $kolom_number sudah digunakan!";
    } else {
        // Tambahkan kategori baru
        $insert_query = "INSERT INTO gudang_kategori (loker_number, kolom_number, nama_kategori) 
                        VALUES ('$loker_number', '$kolom_number', '$nama_kategori')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_msg = "Kategori berhasil ditambahkan di Loker $loker_number Kolom $kolom_number!";
        } else {
            $error_msg = "Gagal menambahkan kategori: " . mysqli_error($conn);
        }
    }
    
    header("Location: gudang.php");
    exit();
}
?>