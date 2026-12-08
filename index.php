<html>
    <?php
    session_start();

    ?>

<head>
    <title>Student Dormitory Application Form</title>
    <link rel="stylesheet" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-white">
    <nav class="navbar bg-body-tertiary ">
        <div class="container justify-content-end nav" >
            <ul class="nav  theme-primary gap-2" id="Tabs" role="tablist">
                 <li class="nav-item" role="presentation">
                    <button class="nav-link" id="session-tab" data-bs-toggle="tab" data-bs-target="#Session" type="button" role="tab" aria-controls="Session" aria-selected="false">[ Session ]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="Cookie-tab" data-bs-toggle="tab" data-bs-target="#Cookie" type="button" role="tab" aria-controls="Cookie" aria-selected="false">[ Cookie ]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="MYSQL-tab" data-bs-toggle="tab" data-bs-target="#MYSQL" type="button" role="tab" aria-controls="MYSQL" aria-selected="false">[ MySQL ]</button>
                </li>
               
            </ul>
        </div>
        <!-- BIG TITLE -->
        <div class="container justify-content-center">
            <h1 class="navbar-brand fs-xl">Student Dormitory Application Form</h1>
        </div>
    </nav>

        <div class="row container justify-content-center needs-validation fg-black mt-10">
            <form class="form-field w-12" data-bs-validate action="\proses.php" method="POST">
                <div class="form-field mb-5">
                    <label for="RegNumInput" class="form-label-mb2">Registration Number :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="RegNumInput" name="RegNumInput" placeholder="Example : 18DIT25F1420" value="<?= htmlspecialchars($_SESSION['RegNum'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required aria-describedby="RegNumError">
                    <div id="RegNumInputError" class="invalid-feedback">Please insert your registration number!!</div>
                </div> 
                <div class="form-field mb-5">
                    <label for="NameInput" class="form-label-mb2">Nama :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="NameInput" name="NameInput" placeholder="Example : Jane Doe"  value="<?= htmlspecialchars($_SESSION['Name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required aria-describedby="NameInputError">
                    <div id="NameInputError" class="invalid-feedback">Please insert your name!</div>
                </div>  
                <div class="form-field mb-5">
                    <label for="RoomNoInput" class="form-label-mb2">Room Number :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="RoomNoInput" name="RoomNoInput" placeholder="Example : A5-1-3" value="<?= htmlspecialchars($_SESSION['RoomNum'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required aria-describedby="RoomNoError">
                    <div id="RoomNoInputError" class="invalid-feedback">Please enter the number selected room!</div>
                </div> 
                <button class="btn-solid theme-primary" type="submit" >Submit</button>
            </form>
        </div>
    <hr>
    <div class="tab-content fg-black">
        <!-- Session -->
        <div class="tab-pane" id="Session" role="tabpanel" aria-labelledby="session-tab" tabindex="0">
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
        <div class="tab-pane" id="Cookie" role="tabpanel" aria-labelledby="cookie-tab" tabindex="0">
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
        <!-- Cookie -->
        <div class="tab-pane" id="MYSQL" role="tabpanel" aria-labelledby="MYSQL-tab" tabindex="0">
         <?php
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
?>

<!-- 3. Output into HTML -->
<div class="container">
     <p>Current MySQL Data : </p>
 <div class="row justify-content-center justify-content-center";>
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

    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
</body>
</html>