<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Dormitory Application Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-white">
    <nav class="navbar bg-1">
        <div class="container justify-content-end">
            <ul class="nav theme-primary gap-2" id="Tabs">
                <li class="nav-item">
                    <a class="btn-solid theme-primary <?= $source === 'session' ? 'active' : '' ?>" href="index.php?source=session">[ Session ]</a>
                </li>
                <li class="nav-item">
                    <a class="btn-solid theme-primary <?= $source === 'cookies' ? 'active' : '' ?>" href="index.php?source=cookies">[ Cookie ]</a>
                </li>
                <li class="nav-item">
                    <a class="btn-solid theme-primary <?= $source === 'mysql' ? 'active' : '' ?>" href="index.php?source=mysql">[ MySQL ]</a>
                </li>
            </ul>
        </div>
        
        <!-- BIG TITLE -->
        <div class="container justify-content-center">
            <h1 class="navbar-brand fs-xl">Student Dormitory Application Form</h1>
        </div>
    </nav>
        
    <div class="w-12 justify-content-center container fg-black mt-5">
        <!-- Borang -->
        <form class="form-field" action="proses.php" method="POST" novalidate>
            <input type="hidden" name="source" value="<?= safe($source) ?>">

            <!-- Reg. number input -->
            <div class="form-field mb-5">
                <label for="RegNumInput" class="form-label fg-black mb-2">Registration Number :<span class="fg-danger">*</span></label>
                <input type="text" id="RegNumInput" name="RegNo" class="form-control mb-3 <?= isset($errors['RegNo']) ? 'is-invalid' : '' ?>" placeholder="Example : 18DIT25F1420" value="<?= safe($data['RegNo']) ?>">
                <div class="fg-danger">
                    <?php if (isset($errors['RegNo'])): ?>
                        <?= safe($errors['RegNo']) ?>
                    <?php endif; ?>
                </div>
            </div> 

            <!-- Name Input -->
            <div class="form-field mb-5">
                <label for="NameInput" class="form-label fg-black mb-2">Nama :<span class="fg-danger">*</span></label>
                <input type="text" id="NameInput" name="Nama" class="form-control mb-3 <?= isset($errors['Nama']) ? 'is-invalid' : '' ?>" placeholder="Example : Jane Doe" value="<?= safe($data['Nama']) ?>">
                <div class="fg-danger">
                    <?php if (isset($errors['Nama'])): ?>
                        <?= safe($errors['Nama']) ?>
                    <?php endif; ?>
                </div>
            </div>  

            <!-- Room number input -->
            <div class="form-field mb-5">
                <label for="RoomNoInput" class="form-label fg-black mb-2">Room Number :<span class="fg-danger">*</span></label>
                <input type="text" id="RoomNoInput" name="RoomNo" class="form-control mb-3 <?= isset($errors['RoomNo']) ? 'is-invalid' : '' ?>" placeholder="Example : A5-2-3" value="<?= safe($data['RoomNo']) ?>">
                <div class="fg-danger">
                    <?php if (isset($errors['RoomNo'])): ?>
                        <?= safe($errors['RoomNo']) ?>
                    <?php endif; ?>
                </div>
            </div> 
                
            <button class="btn-solid theme-primary" type="submit">Submit</button>
        </form>
    </div>
</body>
</html>