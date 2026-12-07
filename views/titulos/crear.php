<?php

require '../../config/Database.php';
require '../../models/Titulo.php';
require '../../models/Publicador.php';

$db = (new Database())->connect();

$tituloModel = new Titulo($db);
$pubModel = new Publicador($db);

$publicadores = $pubModel->getAll();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if($_POST['precio'] < 0){

        die("El precio no puede ser negativo");

    }

    $tituloModel->create($_POST);

    header("Location:index.php");

    exit;
}

include '../../includes/header.php';

?>

<h2>Nuevo Título</h2>

<?php if(isset($error)): ?>

<div class="alert alert-danger">

    <?= $error ?>

</div>

<?php endif; ?>

<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">

    Operación realizada correctamente.

</div>

<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-8">


<form method="POST">

    <div class="mb-3">
        <label class="form-label">ID del Título *</label>
        <input
            type="text"
            name="id_titulo"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Título del Libro *</label>
        <input
            type="text"
            name="titulo"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Tipo</label>
        <input
            type="text"
            name="tipo"
            class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Editorial *</label>

        <select
            name="id_pub"
            class="form-select"
            required>

            <?php foreach($publicadores as $pub): ?>

            <option value="<?= $pub['id_pub'] ?>">
                <?= $pub['nombre_pub'] ?>
            </option>

            <?php endforeach; ?>

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio *</label>
        <input
            type="number"
            step="0.01"
            min="0"
            name="precio"
            class="form-control"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Avance</label>
        <input
            type="number"
            name="avance"
            class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Total de Ventas</label>
        <input
            type="number"
            min="0"
            name="total_ventas"
            class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Notas</label>
        <textarea
            name="notas"
            rows="4"
            class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha de Publicación</label>
        <input
            type="datetime-local"
            name="fecha_pub"
            class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Contrato</label>

        <select
            name="contrato"
            class="form-select">

            <option value="1">
                Sí
            </option>

            <option value="0">
                No
            </option>

        </select>
    </div>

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

</form>

</form>

</div>
</div>

<?php include '../../includes/footer.php'; ?>