<html>
    <?php
    session_start();
    ?>

<head>
    <title>Borang Permohonan Kamsis</title>
    <link rel="stylesheet" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-white">
    <nav class="navbar bg-body-tertiary ">
        <div class="container justify-content-end">
            <button type="button" class="btn m-5 bg-secondary">[ Session ]</button>
            <button type="button" class="btn m-5 bg-secondary">[ Cookies ]</button>
            <button type="button" class="btn m-5 bg-secondary">[ MySQL ]</button>
        </div>
        <div class="container justify-content-center">
            <h1 class="navbar-brand fs-xl">Borang Permohonan Kamsis</h1>
        </div>
    </nav>

        <div class="row container justify-content-center needs-validation fg-black mt-10">
            <form class="form-field w-12" data-bs-validate action="\proses.php" method="POST">
                <div class="form-field mb-5">
                    <label for="NameInput" class="form-label-mb2">Nama :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="NameInput" name="NameInput" placeholder="Contoh : John Doe" required aria-describedby="NameInputError">
                    <div id="NameInputError" class="invalid-feedback">Sila masukkan nama anda!</div>
                </div>  
                <div class="form-field mb-5">
                    <label for="RegNumInput" class="form-label-mb2">No. Pendaftaran :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="RegNumInput" name="RegNumInput" placeholder="Contoh : 18DIT25F1420" required aria-describedby="RegNumError">
                    <div id="RegNumInputError" class="invalid-feedback">Sila masukkan nombor pendaftaran anda!</div>
                </div> 
                <div class="form-field mb-5">
                    <label for="RoomNoInput" class="form-label-mb2">Room Number :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control" id="RoomNoInput" name="RoomNoInput" placeholder="Contoh : A5-1-3" required aria-describedby="RoomNoError">
                    <div id="RoomNoInputError" class="invalid-feedback">Sila masukkan nombor bilik yang anda telah pilih!</div>
                </div> 
                <button class="btn-solid theme-primary" type="submit" >Submit</button>
            </form>
            
    </div>
</body>
</html>