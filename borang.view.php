<!DOCTYPE html>
<html>
<head>
    <title>Student Dormitory Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-white">
    <nav class="navbar bg-body-tertiary ">
        <div class="container justify-content-end" >
            <ul class="nav  theme-primary gap-2" id="Tabs">
                 <li class="nav-item" role="presentation">
                    <button href="index.php?source=session" class="btn btn-primary">[ Session ]</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button href="index.php?source=cookies" class="btn btn-primary">[ Cookie ]</button>
                </li>
                <li class="nav-item">
                    <button href="index.php?source=mysql" class="btn btn-primary">[ MySQL ]</button>
                </li>
               
            </ul>
        </div>
        <!-- BIG TITLE -->
        <div class="container justify-content-center">
            <h1 class="navbar-brand fs-xl">Student Dormitory Application Form</h1>
        </div>
    </nav>
        
    <div class="w-12 justify-content-center container fg-black">
        <!-- Borang -->
            <form class="form-field w-12 " action="proses.php" method="POST" novalidate>
                <input type="hidden" name="source" value="<?= safe($source) ?>">

                <!-- Reg. number input -->
                <div class="form-field mb-5">
                    <label for="RegNumInput" class="form-label-mb2">Registration Number :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control mb-3 <?= isset($errors['regno']) ? 'is-invalid' : '' ?>" placeholder="Example : 18DIT25F1420" value=" <?= safe($data['regno']) ?>">
                    <div class="fg-danger">
                        <?php if (isset($errors['regno'])): ?>
                            <?= safe($errors['regno']) ?>
                        <?php endif; ?>
                    </div>
                </div> 

                <!-- Name Input -->
                <div class="form-field mb-5">
                    <label for="NameInput" class="form-label-mb2">Nama :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control mb-3 <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" placeholder="Example : Jane Doe" value=" <?= safe($data['nama']) ?>">
                    <div class="fg-danger">
                        <?php if (isset($errors['nama'])): ?>
                            <?= safe($errors['nama']) ?>
                        <?php endif; ?>
                    </div>
                </div>  
                <!-- Room number input -->
                <div class="form-field mb-5">
                    <label for="RoomNoInput" class="form-label-mb2">Room Number :<span class="fg-danger">*</span></label>
                    <input type="text" class="form-control mb-3 <?= isset($errors['roomno']) ? 'is-invalid' : '' ?>" placeholder="Example : A5-2-3" value=" <?= safe($data['roomno']) ?>">
                        <div class="fg-danger">
                            <?php if (isset($errors['roomno'])): ?>
                                <?= safe($errors['roomno']) ?>
                            <?php endif; ?>
                        </div>
                </div> 
                    
                <button class="btn-solid theme-primary" type="submit" >Submit</button>
                </form>

    </div>

</body>
</html>