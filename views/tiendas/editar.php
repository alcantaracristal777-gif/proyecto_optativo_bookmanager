<?php

require '../../config/Database.php';
require '../../models/Tienda.php';

$db = (new Database())->connect();

$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID no recibido");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $datos = [
        'id_tienda' => $_POST['id_tienda'],
        'nombre_tienda' => $_POST['nombre_tienda'],
        'direcc_tienda' => $_POST['direcc_tienda'],
        'ciudad' => $_POST['ciudad'],
        'estado' => $_POST['estado'],
        'pais' => $_POST['pais'],
        'cod_postal' => $_POST['cod_postal'],
        'terminos' => $_POST['terminos']
    ];

    if(empty(trim($_POST['nombre_tienda']))){

        $error = "Debe indicar el nombre de la tienda.";

    } else {

        $tiendaModel->update($datos);

        header("Location:index.php?success=1");

        exit;
    }
}

$tienda = $tiendaModel->getById($id);

if (!$tienda) {
    die("No se encontró la tienda");
}

include '../../includes/header.php';
?>

<h2>Editar Tienda</h2>

<div class="row justify-content-center">
<div class="col-md-8">

<form method="POST">

    <div class="mb-3">
        <label>ID</label>
        <input
            type="text"
            name="id_tienda"
            class="form-control"
            value="<?= $tienda['id_tienda']; ?>"
            readonly>
    </div>

    <div class="mb-3">
        <label>Nombre</label>
        <input
            type="text"
            name="nombre_tienda"
            class="form-control"
            value="<?= $tienda['nombre_tienda']; ?>">
    </div>

    <div class="mb-3">
        <label>Dirección</label>
        <input
            type="text"
            name="direcc_tienda"
            class="form-control"
            value="<?= $tienda['direcc_tienda']; ?>">
    </div>

    <div class="mb-3">
        <label>Ciudad</label>
        <input
            type="text"
            name="ciudad"
            class="form-control"
            value="<?= $tienda['ciudad']; ?>">
    </div>

    <div class="mb-3">
        <label>Estado</label>
        <input
            type="text"
            name="estado"
            class="form-control"
            value="<?= $tienda['estado']; ?>">
    </div>

    <div class="mb-3">
        <label>País</label>
        <input
            type="text"
            name="pais"
            class="form-control"
            value="<?= $tienda['pais']; ?>">
    </div>

    <div class="mb-3">
        <label>Código Postal</label>
        <input
            type="text"
            name="cod_postal"
            class="form-control"
            value="<?= $tienda['cod_postal']; ?>">
    </div>

    <div class="mb-3">
        <label>Términos</label>
        <input
            type="text"
            name="terminos"
            class="form-control"
            value="<?= $tienda['terminos']; ?>">
    </div>

    <button type="submit" class="btn btn-primary">
        Actualizar
    </button>

    <a href="index.php" class="btn btn-secondary">
        Cancelar
    </a>

</form>

</form>

</div>
</div>

<?php include '../../includes/footer.php'; ?>

