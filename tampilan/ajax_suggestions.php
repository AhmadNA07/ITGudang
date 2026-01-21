<?php
include '../db/config.php';

header('Content-Type: application/json');

if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'get_suggestions') {
    $search = isset($_POST['search']) ? clean_input($_POST['search']) : '';
    
    if (strlen($search) < 2) {
        echo json_encode(['success' => false, 'message' => 'Search term too short']);
        exit;
    }
    
    $suggestions = [];
    
    // 1. Cari EXACT match di kedua tabel
    $queryExact = "(SELECT DISTINCT nama_barang, 'exact' as match_type
                    FROM workshop_barang 
                    WHERE nama_barang = ? 
                    LIMIT 3)
                   UNION
                   (SELECT DISTINCT nama_barang, 'exact' as match_type
                    FROM gudang_barang 
                    WHERE nama_barang = ? 
                    LIMIT 3)
                   LIMIT 5";
    
    $stmtExact = mysqli_prepare($conn, $queryExact);
    if ($stmtExact) {
        mysqli_stmt_bind_param($stmtExact, "ss", $search, $search);
        mysqli_stmt_execute($stmtExact);
        $resultExact = mysqli_stmt_get_result($stmtExact);
        
        while ($row = mysqli_fetch_assoc($resultExact)) {
            $suggestions[] = $row;
        }
        mysqli_stmt_close($stmtExact);
    }
    
    // 2. Cari yang DIMULAI dengan search term
    if (count($suggestions) < 5) {
        $queryStartsWith = "(SELECT DISTINCT nama_barang, 'starts_with' as match_type
                            FROM workshop_barang 
                            WHERE nama_barang LIKE ? 
                            AND nama_barang != ?
                            LIMIT 3)
                           UNION
                           (SELECT DISTINCT nama_barang, 'starts_with' as match_type
                            FROM gudang_barang 
                            WHERE nama_barang LIKE ? 
                            AND nama_barang != ?
                            LIMIT 3)
                           LIMIT " . (5 - count($suggestions));
        
        $stmtStartsWith = mysqli_prepare($conn, $queryStartsWith);
        if ($stmtStartsWith) {
            $searchStart = $search . '%';
            mysqli_stmt_bind_param($stmtStartsWith, "ssss", $searchStart, $search, $searchStart, $search);
            mysqli_stmt_execute($stmtStartsWith);
            $resultStartsWith = mysqli_stmt_get_result($stmtStartsWith);
            
            while ($row = mysqli_fetch_assoc($resultStartsWith)) {
                $suggestions[] = $row;
            }
            mysqli_stmt_close($stmtStartsWith);
        }
    }
    
    // 3. Cari yang MENGANDUNG search term
    if (count($suggestions) < 5) {
        $queryContains = "(SELECT DISTINCT nama_barang, 'contains' as match_type
                          FROM workshop_barang 
                          WHERE nama_barang LIKE ? 
                          AND nama_barang NOT LIKE ?
                          AND nama_barang != ?
                          LIMIT 3)
                         UNION
                         (SELECT DISTINCT nama_barang, 'contains' as match_type
                          FROM gudang_barang 
                          WHERE nama_barang LIKE ? 
                          AND nama_barang NOT LIKE ?
                          AND nama_barang != ?
                          LIMIT 3)
                         LIMIT " . (5 - count($suggestions));
        
        $stmtContains = mysqli_prepare($conn, $queryContains);
        if ($stmtContains) {
            $searchWild = '%' . $search . '%';
            $searchStart = $search . '%';
            mysqli_stmt_bind_param($stmtContains, "ssssss", $searchWild, $searchStart, $search, $searchWild, $searchStart, $search);
            mysqli_stmt_execute($stmtContains);
            $resultContains = mysqli_stmt_get_result($stmtContains);
            
            while ($row = mysqli_fetch_assoc($resultContains)) {
                $suggestions[] = $row;
            }
            mysqli_stmt_close($stmtContains);
        }
    }
    
    // Hapus duplikat
    $uniqueSuggestions = [];
    $seen = [];
    
    foreach ($suggestions as $suggestion) {
        $key = $suggestion['nama_barang'];
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $uniqueSuggestions[] = $suggestion;
        }
    }
    
    echo json_encode([
        'success' => true,
        'search' => $search,
        'suggestions' => $uniqueSuggestions,
        'total_found' => count($uniqueSuggestions)
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);

function clean_input($data) {
    global $conn;
    if (!empty($data)) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        $data = mysqli_real_escape_string($conn, $data);
    }
    return $data;
}
?>