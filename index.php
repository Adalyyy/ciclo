<?php include 'navbar.php';?>
<?php include 'header.php';?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-3">
            <div class="card p-4 shadow">
                <form method="POST" action="logica.php">
                    <h2 class="fw-light text-center mb-4 titulo-form">¿De qué año deseas calcular el elemento?</h2>
                    <label for="year">Ingrese el año:</label>
                    <input type="number" name="year" id="year" class="form-control input-year" required>    
                    <button type="submit" class="btn btn-danger mt-3">Calcular</button>
                    <button type="reset" class="btn btn-outline-danger mt-3">Limpiar datos</button> 
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php';?>