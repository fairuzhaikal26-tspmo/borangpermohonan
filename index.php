
    <?php
    session_start();

    ?>
    
    <?php

    function e(?string $text): string
    {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }


    function alert(string $message, string $type = 'danger'): string
    {
    return '<div class="alert bg-subtle-danger alert-' . e($type) . '">' . e($message) . '</div>';
    }

    # CONNECTS TO THE DATABASE 
    
            $host = "localhost";
            $user = "root";
            $pass = "";
            $dbname = "permohonan";

        try {
    // 1. Connect to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Fetch the data
    $stmt = $pdo->query("SELECT RegNo, Nama, RoomNo FROM pemohon");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
        
        
        require 'borang.view.php' ?>


