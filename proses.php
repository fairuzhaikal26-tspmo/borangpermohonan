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
    'regno' => trim($_POST['regno'] ?? ''),
    'nama' => trim($_POST['nama'] ?? ''),
    'roomno' => trim($_POST['roomno'] ?? '')
]

//php validation
$errors = [];

//check if required data is filled
$requirement = [
    'regno' => 'Sila isi nombor pendaftaran anda!',
    'nama' =>  'Sila isi nama anda!',
    'roomno' =>  'Sila isi nombor bilik yang dipilih!'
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

    header("Location index.php?source=" . urlencode($source));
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
$sqldata = $conn->query(
    "SELECT id FROM pemohon ORDER BY id DESC LIMIT 1"
);

if ($sqldata && $sqldata->num_rows > 0){

    $row = $sqldata->fetch_assoc();
    $id = (int)$row['id'];

    $stmt = $conn->prepare(
        "UPDATE pemohon SET RegNo = ?, Nama = ?, RoomNo = ? WHERE id = ?"
    );

    $stmt->bind_param(
        "sssi"
        $data['RegNo'],
        $data['Nama'],
        $data['RoomNo'],
        $id
    );

    $stmt->execute();
    $stmt->close();
}






/*
// Validates the input on the server
$NamaValidation = (string) filter_input(INPUT_POST, 'Name');
$RegNoValidation = (string) filter_input(INPUT_POST, 'RegNum');
$RoomNoValidation = (string) filter_input(INPUT_POST, 'RoomNum');

// Fetching the data from the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $NamaT   = trim($_POST["NameInput"] ?? '');
    $RegNoT  = trim($_POST["RegNumInput"] ?? '');
    $RoomNoT = trim($_POST["RoomNoInput"] ?? '');

    //error array
    $inputerror = [];
    
    //Check each 
    // if everything is empty
    if(empty($RoomNoT)){
            $inputerror['RoomNumErr'] = 'Please enter your room number.';
            $inputerror['NameErr'] = 'Please enter your full name.';
            $inputerror['RegNumErr'] = 'Please enter your registration number.';
            $_SESSION['inputerror'] = $inputerror;
    }
    // if Name and RegNum is empty
    if(empty($NamaT)){
            $inputerror['NamaErr'] = 'Please enter your full name.';
            $inputerror['RegNumErr'] = 'Please enter your registration number.';
            $_SESSION['inputerror'] = $inputerror;
    }
    // if only RegNum is empty
    if(empty($RegNoT)){
            $inputerror['RegNumErr'] = 'Please enter your registration number.';
            $_SESSION['inputerror'] = $inputerror;
    }
    if(!empty($inputerror)) {
        header('Location: index.php?error=invalid');
    }else{
                //Creating Session
                $_SESSION["Name"] = $_POST["NameInput"];
                $_SESSION["RegNum"] = $_POST["RegNumInput"];
                $_SESSION["RoomNum"] = $_POST["RoomNoInput"];

                $Nama   = $_POST["NameInput"];
                $RegNo  = $_POST["RegNumInput"];
                $RoomNo = $_POST["RoomNoInput"];

                //Creating Cookie
                $cookie_namevalue = $_SESSION["Name"];
                $cookie_regnum = $_SESSION["RegNum"];
                $cookie_roomnum = $_SESSION["RoomNum"];
                setcookie("username", $cookie_namevalue, time() + (60), "/");
                setcookie("userregnum", $cookie_regnum, time() + (60), "/");
                setcookie("userroomnum",$cookie_roomnum , time() + (60), "/");

             
                
                // Preparing the query only if input field is filled
                $stmt = $conn->prepare("INSERT INTO pemohon (RegNo, Nama, RoomNo) VALUES (?,?,?) ON DUPLICATE KEY UPDATE Nama = VALUES(Nama), RoomNo = VALUES(RoomNo)");
                $stmt->bind_param("sss", $RegNo, $Nama, $RoomNo);
                $stmt->execute();
                $stmt->close();

                $conn->close();
                
                //Sends the user back to index.php
                header('Location: index.php');

                exit();
            }
            
        }
*/     
?>
