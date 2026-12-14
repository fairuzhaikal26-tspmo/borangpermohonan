
    <?php
    session_start();

    ?>

    <?php

    
   //Connecting to database
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "permohonan";

    $conn = new mysqli($host, $user, $pass, $dbname);

    $source = $_GET['source'] ?? 'session';

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

// empty default data
$data = [
    'RegNo' => '',
    'Nama' => '',
    'RoomNo' => '',
];

// Get session data
if ($source === 'session' && isset($_SESSION['pemohon'])) {
    $data = array_merge($data, $_SESSION['pemohon']);
}

// Get cookie data
if ($source === 'cookies' && isset($_COOKIE['pemohon'])) {
    $cookieData = json_decode($_COOKIE['pemohon'], true);

    if (is_array($cookieData)) {
        $data = array_merge($data, $cookieData);
    }
}

// Get SQL data
if ($source === 'mysql') {
    $result = $conn->query(
        "SELECT * FROM pemohon"
    );

    if ($result && $result->num_rows > 0) {
        $data = array_merge($data, $result->fetch_assoc());
    }
}

$errors = $_SESSION['form_errors'] ?? [];
$oldInput = $_SESSION['old_input'] ?? [];

if (!empty($oldInput)) {
    $data = array_merge($data, $oldInput);
}

unset($_SESSION['form_errors']);
unset($_SESSION['old_input']);

//To avoid XSS by using htmlspecialchars
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

require 'borang.view.php' ?>


