<!DOCTYPE html>
<html lang="id">

<head>

    <?= $this->include('layouts/header') ?>

</head>

<body>

<?= $this->include('layouts/navbar') ?>
<div class="container-fluid">
    <div class="row">
        <?= $this->include('layouts/sidebar') ?>    
    
        <?= $this->renderSection('content') ?>
    </div>
</div>
    
<?= $this->include('layouts/script') ?>

</body>

</html>