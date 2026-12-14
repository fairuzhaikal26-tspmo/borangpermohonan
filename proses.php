<?php
session_start();

//Creating Session
$_SESSION["Name"] = $_POST["NameInput"];
$_SESSION["RegNum"] = $_POST["RegNumInput"];
$_SESSION["RoomNum"] = $_POST["RoomNoInput"];

//Creating Cookie
$cookie_namevalue = $_SESSION["Name"];
$cookie_regnum = $_SESSION["RegNum"];
$cookie_roomnum = $_SESSION["RoomNum"];
setcookie("username", $cookie_namevalue, time() + (60), "/");
setcookie("userregnum", $cookie_regnum, time() + (60), "/");
setcookie("userroomnum",$cookie_roomnum , time() + (60), "/");

// Validates the input on the server
$NamaValidation = (string) filter_input(INPUT_POST, 'Name');
$RegNoValidation = (string) filter_input(INPUT_POST, 'RegNum');
$RoomNoValidation = (string) filter_input(INPUT_POST, 'RoomNum');





//Connecting to database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "permohonan";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Fetching the data from the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $Nama = $_SESSION["Name"];
    $RegNo = $_SESSION["RegNum"];
    $RoomNo = $_SESSION["RoomNum"];
    if(empty($Nama)){
           header('Location: index.php?error=invalid');
    }else{
        header('Location: index.php');
    }
}

// Preparing the query
    $stmt = $conn->prepare("INSERT INTO pemohon (RegNo, Nama, RoomNo) VALUES (?,?,?) ON DUPLICATE KEY UPDATE Nama = VALUES(Nama)");
    $stmt->bind_param("sss", $RegNo, $Nama, $RoomNo);

        if ($stmt->execute()) {
            echo "Saved to database!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();

    $conn->close();





?>
