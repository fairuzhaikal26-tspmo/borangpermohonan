<?php
session_start();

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

                //Connecting to database
                    $host = "localhost";
                    $user = "root";
                    $pass = "";
                    $dbname = "permohonan";

                    $conn = new mysqli($host, $user, $pass, $dbname);
                    
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                
                // Preparing the query only if input field is filled
                $stmt = $conn->prepare("INSERT INTO pemohon (RegNo, Nama, RoomNo) VALUES (?,?,?) ON DUPLICATE KEY UPDATE Nama = VALUES(Nama), RoomNo = VALUES(RoomNo)");");
                $stmt->bind_param("sss", $RegNo, $Nama, $RoomNo);
                $stmt->execute();
                $stmt->close();

                $conn->close();
                
                //Sends the user back to index.php
                header('Location: index.php');

                exit();
            }
            
        }
        
?>
