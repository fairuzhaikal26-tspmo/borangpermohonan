<?php
session_start();

// Establish connection with the database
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

//data source
$source = $_POST['source'] ?? 'session';

if (!in_array($source, ['session', 'cookies', 'mysql'], true)) {
    $source = 'session';
}

// Taking the data from our form
$data = [
    'RegNo' => trim($_POST['RegNo'] ?? ''),
    'Nama' => trim($_POST['Nama'] ?? ''),
    'RoomNo' => trim($_POST['RoomNo'] ?? '')
];

//php validation
$errors = [];

//check if required data is filled
$requirement = [
    'RegNo' => 'Sila isi nombor pendaftaran anda!',
    'Nama' =>  'Sila isi nama anda!',
    'RoomNo' =>  'Sila isi nombor bilik yang dipilih!'
];

foreach($requirement as $field => $message) {
    if ($data[$field] === ''){
        $errors[$field] = $message;
    }
}

//Send back to the form if an error occurs
if(!empty($errors)){

    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = $data;

    header("Location: index.php?source=" . urlencode($source));
    exit();
}

//Storing data
//Session
$_SESSION['pemohon'] = $data;

//Cookie
setcookie(
    'pemohon', json_encode($data), time() + 120, '/'
);

//MySQL
$result = $conn->query(
    "SELECT id FROM pemohon ORDER BY id DESC LIMIT 1"
);

if ($result && $result->num_rows > 0){

    $row = $result->fetch_assoc();

    $stmt = $conn->prepare(
        "UPDATE pemohon SET RegNo = ?, Nama = ?, RoomNo = ? WHERE id = ?"
    );

    $stmt->bind_param(
        "sssi",
        $data['RegNo'],
        $data['Nama'],
        $data['RoomNo'],
        $id
    );

    $stmt->execute();
    $stmt->close();

    //Make sure only one data can be stored
    $stmt = $conn->prepare(
        "DELETE FROM pemohon WHERE id != ?"
    );
    $stmt->bind_param("1", $id);
    $stmt->execute();
    $stmt->close();
}else{

$stmt = $conn->prepare(
        "INSERT INTO pemohon
        (RegNo, Nama, RoomNo)
        VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "sss",
        $data['RegNo'],
        $data['Nama'],
        $data['RoomNo']
    );

    $stmt->execute();
    $stmt->close();
}

// close the connection with the database
$conn->close();

// Back to form
header("Location: index.php?source=".urlencode($source));
exit();
?>

