<?php

require '../../config/Database.php';
require '../../models/Titulo.php';
require '../../models/Publicador.php';

$db = (new Database())->connect();

$tituloModel = new Titulo($db);
$pubModel = new Publicador($db);

$publicadores = $pubModel->getAll();

$id = $_GET['id'] ?? null;

if(!$id){
    die("ID no recibido");
}

$titulo = $tituloModel->getById($id);

if(!$titulo){
    die("Título no encontrado");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $datos = [
        'id_titulo' => $_POST['id_titulo'],
        'titulo' => trim($_POST['titulo']),
        'tipo' => $_POST['tipo'],
        'id_pub' => $_POST['id_pub'],
        'precio' => $_POST['precio'],
        'avance' => $_POST['avance'],
        'total_ventas' => $_POST['total_ventas'],
        'notas' => trim($_POST['notas']),
        'fecha_pub' => $_POST['fecha_pub'],
        'contrato' => $_POST['contrato']
    ];

    if(empty($datos['titulo'])){

        $error = "Debe introducir un título.";

    } elseif($datos['precio'] < 0){

        $error = "El precio no puede ser negativo.";

    } else {

        $tituloModel->update($datos);

        header("Location:index.php?success=1");

        exit;
    }
}

include '../../includes/header.php';

?>

<h2>Editar Título</h2>

<?php if(isset($error)): ?>

<div class="alert alert-danger">

    <?= $error ?>

</div>

<?php endif; ?>

<div class="row justify-content-center">
<div class="col-md-8">

<form method="POST">

    <div class="mb-3">

        <label class="form-label">

            ID del Título

        </label>

        <input
            type="text"
            name="id_titulo"
            class="form-control"
            value="<?= $titulo['id_titulo'] ?>"
            readonly>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Título del Libro *

        </label>

        <input
            type="text"
            name="titulo"
            class="form-control"
            value="<?= $titulo['titulo'] ?>"
            required>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Tipo

        </label>

        <select
            name="tipo"
            class="form-select">

            <option value="business"
            <?= $titulo['tipo']=='business'?'selected':'' ?>>
            Business
            </option>

            <option value="popular_comp"
            <?= $titulo['tipo']=='popular_comp'?'selected':'' ?>>
            Popular Computer
            </option>

            <option value="psychology"
            <?= $titulo['tipo']=='psychology'?'selected':'' ?>>
            Psychology
            </option>

            <option value="trad_cook"
            <?= $titulo['tipo']=='trad_cook'?'selected':'' ?>>
            Traditional Cooking
            </option>

            <option value="mod_cook"
            <?= $titulo['tipo']=='mod_cook'?'selected':'' ?>>
            Modern Cooking
            </option>

        </select>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Editorial

        </label>

        <select
            name="id_pub"
            class="form-select">

            <?php foreach($publicadores as $pub): ?>

            <option
                value="<?= $pub['id_pub'] ?>"
                <?= $titulo['id_pub'] == $pub['id_pub'] ? 'selected' : '' ?>>

                <?= $pub['nombre_pub'] ?>

            </option>

            <?php endforeach; ?>

        </select>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Precio

        </label>

        <input
            type="number"
            step="0.01"
            min="0"
            name="precio"
            class="form-control"
            value="<?= $titulo['precio'] ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">

            Avance

        </label>

        <input
            type="number"
            name="avance"
            class="form-control"
            value="<?= $titulo['avance'] ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">

            Total Ventas

        </label>

        <input
            type="number"
            min="0"
            name="total_ventas"
            class="form-control"
            value="<?= $titulo['total_ventas'] ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">

            Notas

        </label>

        <textarea
            name="notas"
            rows="4"
            class="form-control"><?= $titulo['notas'] ?></textarea>

    </div>

    <div class="mb-3">

        <label class="form-label">

            Fecha de Publicación

        </label>

        <input
            type="datetime-local"
            name="fecha_pub"
            class="form-control"
            value="<?= date('Y-m-d\TH:i', strtotime($titulo['fecha_pub'])) ?>">

    </div>

    <div class="mb-3">

        <label class="form-label">

            Contrato

        </label>

        <select
            name="contrato"
            class="form-select">

            <option
                value="1"
                <?= $titulo['contrato']=='1'?'selected':'' ?>>

                Sí

            </option>

            <option
                value="0"
                <?= $titulo['contrato']=='0'?'selected':'' ?>>

                No

            </option>

        </select>

    </div>

    <button
        type="submit"
        class="btn btn-primary">

        Actualizar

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