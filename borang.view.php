<!DOCTYPE html>
<html>
<head>
    <title>Student Dormitory Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<?php

  function e(?string $text): string
    {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
    }


    function alert(string $message, string $type = 'danger'): string
    {
    return '<div class="alert bg-subtle-danger alert fg-danger m-3-' . e($type) . '">' . e($message) . '</div>';
    }

$error = (string) filter_input(INPUT_GET, 'error');

$messages = [
    'invalid' => 'Sila masukkan semua data!',
];

//inputerror 
$inputerror = $_SESSION['inputerror'] ?? [];


?>
<body class="bg-white">
    <nav class="navbar bg-body-tertiary ">
        <div class="container justify-content-end" >
            <ul class="nav  theme-primary gap-2" id="Tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active invisible" id="borang-tab" data-bs-toggle="tab" data-bs-target="#Borang" type="button" role="tab" aria-controls="tabs" aria-selected="true"></button>
                </li>
                 <li class="nav-item" role="presentation">
                    <button class="nav-link" id="session-tab" data-bs-toggle="tab" data-bs-target="#Session" type="button" role="tab" aria-controls="tabs" aria-selected="false">[ Session ]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="cookie-tab" data-bs-toggle="tab" data-bs-target="#Cookie" type="button" role="tab" aria-controls="tabs" aria-selected="false">[ Cookie ]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="MYSQL-tab" data-bs-toggle="tab" data-bs-target="#MYSQL" type="button" role="tab" aria-controls="tabs" aria-selected="false">[ MySQL ]</button>
                </li>
               
            </ul>
        </div>
        <!-- BIG TITLE -->
        <div class="container justify-content-center">
            <h1 class="navbar-brand fs-xl">Student Dormitory Application Form</h1>
        </div>
    </nav>
        
    <div class="tab-content fg-black">
        <!-- Borang -->
        <div class="tab-pane fade active show" id="Borang" role="tabpanel" aria-labelledby="borang-tab" tabindex="0">
                <div class="fg-danger m-3">
                    <?= isset($messages[$error]) ? alert($messages[$error]) : '' ?>
                </div>
            <div class="row container justify-content-center needs-validation fg-black mt-10">
                <form class="form-field w-12" action="\proses.php" method="POST">
                    <div class="form-field mb-5">
                        <label for="RegNumInput" class="form-label-mb2">Registration Number :<span class="fg-danger">*</span></label>
                        <input type="text" class="form-control mb-3" id="RegNumInput" name="RegNumInput" placeholder="Example : 18DIT25F1420" value="<?= htmlspecialchars($_SESSION['RegNum'] ?? '', ENT_QUOTES, 'UTF-8') ?>" >
                        <div class="fg-danger">
                            <?= isset($inputerror['RegNumErr']) ? e($inputerror['RegNumErr']) : '' ?>
                        </div>
                    </div> 
                    <div class="form-field mb-5">
                        <label for="NameInput" class="form-label-mb2">Nama :<span class="fg-danger">*</span></label>
                        <input type="text" class="form-control mb-3" id="NameInput" name="NameInput" placeholder="Example : Jane Doe"  value="<?= htmlspecialchars($_SESSION['Name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" >
                        <div class="fg-danger">
                            <?= isset($inputerror['NameErr']) ? e($inputerror['NameErr']) : '' ?>
                        </div>
                    </div>  
                    <div class="form-field mb-5">
                        <label for="RoomNoInput" class="form-label-mb2">Room Number :<span class="fg-danger">*</span></label>
                        <input type="text" class="form-control mb-3" id="RoomNoInput" name="RoomNoInput" placeholder="Example : A5-1-3" value="<?= htmlspecialchars($_SESSION['RoomNum'] ?? '', ENT_QUOTES, 'UTF-8') ?>" >
                        <div class="fg-danger">
                            <?= isset($inputerror['RoomNumErr']) ? e($inputerror['RoomNumErr']) : '' ?>
                        </div>
                    </div> 
                    <button class="btn-solid theme-primary" type="submit" >Submit</button>
                </form>
            </div>
        </div>
        <hr>
        <!-- Session -->
        <div class="tab-pane fade m-3" id="Session" role="tabpanel" aria-labelledby="session-tab" tabindex="0">
            <p>Current Session :</p>
            
             <?php
                if (isset($_SESSION["Name"])){
                    echo "<b>Name : </b>", $_SESSION["Name"], "<br>";
                    echo "<b>Registration Number :</b> ", $_SESSION["RegNum"], "<br>";
                    echo "<b>Room Number : </b>", $_SESSION["RoomNum"], "<br>";
                }else{
                    echo "No session data found!";
                }
            ?>
        </div>    
        <!-- Cookie -->
        <div class="tab-pane fade m-3" id="Cookie" role="tabpanel" aria-labelledby="cookie-tab" tabindex="0">
        <p>Current Cookie (Disappears after a minute!) :</p>
         <?php 
                if (isset($_COOKIE["username"])){
                    echo "<b>Name : </b>", $_COOKIE["username"], "<br>";
                    echo "<b>Registration Number :</b> ", $_COOKIE["userregnum"], "<br>";
                    echo "<b>Room Number : </b>", $_COOKIE["userroomnum"], "<br>";
                }else{
                    echo "No cookie data found!";
                }
            ?>
        </div>
        <!-- SQL -->
        <div class="tab-pane fade" id="MYSQL" role="tabpanel" aria-labelledby="MYSQL-tab" tabindex="0">
            <div class="container">
                <!-- Output into HTML -->
                <p>Current MySQL Data : </p>
                <div class="row justify-content-center";>
                    <table class="fg-black table-bordered" cellpadding="8" cellspacing="0">
                        <thead>
                            <tr class="bg-primary">
                                <th>Registration Number</th>
                                <th>Name</th>
                                <th>Room Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rows)): ?>
                            <?php foreach ($rows as $row): ?>
                            <tr class="bg-muted-primary border-black fg-white">
                                <td ><?= htmlspecialchars($row['RegNo']) ?></td>
                                <td><?= htmlspecialchars($row['Nama']) ?></td>
                                <td><?= htmlspecialchars($row['RoomNo']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="3">No records found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php 
unset($_SESSION['inputerror']);
?>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>