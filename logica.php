<?php
include 'header.php';
include 'navbar.php';

$year=$_POST['year'];
$residuo = ($year-4) % 10;

switch ($residuo) {
    case 0:
    case 1:
        $elmt = "Madera";
        break;

    case 2:
    case 3:
        $elmt = "Fuego";
        break;

    case 4:
    case 5:
        $elmt = "Tierra";
        break;

    case 6:
    case 7:
        $elmt = "Metal";
        break;

    case 8:
    case 9:
        $elmt = "Agua";
        break;
}

$archivo =$elmt.".png";
$img= "<img src='./css/img/$archivo' alt='$elmt' width='300'>";

include 'footer.php';
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-3">
            <div class="card">
                <h3>El elemento es: <?=$elmt?></h3>
                <?= $img ?>
                <a href="./index.php" class="btn btn-outline-primary mt-4 w-100">Volver</a>
            </div>
        </div>
    </div>
</div>
