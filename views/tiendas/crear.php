<?php

require '../../config/Database.php';
require '../../models/Tienda.php';

$db = (new Database())->connect();

$tienda = new Tienda($db);

if($_SERVER["REQUEST_METHOD"]=="POST"){

    if(empty(trim($_POST['id_tienda']))){

        $error = "El ID de la tienda es obligatorio.";

    }
    elseif(empty(trim($_POST['nombre_tienda']))){

        $error = "El nombre de la tienda es obligatorio.";

    }
    elseif(strlen($_POST['id_tienda']) > 4){

        $error = "El ID debe tener máximo 4 caracteres.";

    }
    else{

        $tienda->create($_POST);

        header("Location:index.php?success=1");

        exit;
    }
}

include '../../includes/header.php';

?>

<h2>Nueva Tienda</h2>

<div class="row justify-content-center">
<div class="col-md-8">

<form method="POST">

<div class="mb-3">
<label>ID</label>
<input type="text" name="id_tienda" class="form-control">
</div>

<div class="mb-3">
<label>Nombre</label>
<input type="text" name="nombre_tienda" class="form-control">
</div>

<div class="mb-3">
<label>Dirección</label>
<input type="text" name="direcc_tienda" class="form-control">
</div>

<div class="mb-3">
<label>Ciudad</label>
<input type="text" name="ciudad" class="form-control">
</div>

<div class="mb-3">
<label>Estado</label>
<input type="text" name="estado" class="form-control">
</div>

<div class="mb-3">
<label>País</label>
<input type="text" name="pais" class="form-control">
</div>

<div class="mb-3">
<label>Código Postal</label>
<input type="text" name="cod_postal" class="form-control">
</div>

<div class="mb-3">
<label>Términos</label>
<input type="text" name="terminos" class="form-control">
</div>

<div class="d-flex gap-2 mt-3">

    <button
        type="submit"
        class="btn btn-success">

        Guardar

    </button>

    <a
        href="index.php"
        class="btn btn-secondary">

        Cancelar

    </a>

</div>

</form>

</form>

</div>
</div>

<?php include '../../includes/footer.php'; ?>