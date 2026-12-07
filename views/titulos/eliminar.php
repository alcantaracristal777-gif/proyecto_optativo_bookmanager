<?php

require '../../config/Database.php';
require '../../models/Titulo.php';

$db = (new Database())->connect();

$model = new Titulo($db);

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if(isset($_POST['confirmar'])){

    $model->delete($id);

    header("Location:index.php");

    exit;
}

$titulo = $model->getById($id);

include '../../includes/header.php';

?>

<div class="card">

<div class="card-header bg-danger text-white">

Eliminar Título

</div>

<div class="card-body">

<h4>

¿Desea eliminar este título?

</h4>

<p>

<strong>

<?= $titulo['titulo'] ?>

</strong>

</p>

<form method="POST">

<input
        type="hidden"
        name="id"
        value="<?= $id ?>">

    <button
        type="submit"
        name="confirmar"
        class="btn btn-danger">

        Sí, eliminar

    </button>

<a href="index.php" class="btn btn-secondary">

Cancelar

</a>

</form>

</div>

</div>

<?php include '../../includes/footer.php'; ?>