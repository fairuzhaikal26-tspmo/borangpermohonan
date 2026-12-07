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

echo "<h1 style=\"text-align:center;\">Application Accepted!</h1><br><br>";
echo "<h1 style=\"text-align:center;\"><a href=\"/index.php\">Back</a></h1>"

#Code if using MySQL aka Database (we are only using $_SESSION for the time being, I am just testing MySQL)
/*

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "permohonan";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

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