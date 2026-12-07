<?php
session_start();

$_SESSION["Name"] = $_POST["NameInput"];
$_SESSION["RegNum"] = $_POST["RegNumInput"];
$_SESSION["RoomNum"] = $_POST["RoomNoInput"];

echo "Permohonan diterima!<br><br>";

#Code if using MySQL aka Database (we are only using $_SESSION for the time being, I am just testing MySQL)
/*
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "permohonan";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $Nama = $_SESSION["Name"];
    $RegNo = $_SESSION["RegNum"];
    $RoomNo = $_SESSION["RoomNum"];

    $stmt = $conn->prepare("INSERT INTO pemohon (nama, regnum, roomnum))
    $stmt->bind_param("ss", $Nama, $RegNo, $RoomNo);

        if ($stmt->execute()) {
            echo "Saved to database!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }

    $conn->close();
    ?>
}
*/
?>