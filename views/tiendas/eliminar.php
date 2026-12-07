<?php

require '../../config/Database.php';
require '../../models/Tienda.php';

$db = (new Database())->connect();

$tiendaModel = new Tienda($db);

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (isset($_POST['confirmar'])) {

    $tiendaModel->delete($id);

    header("Location:index.php");
    exit;
}

$tienda = $tiendaModel->getById($id);

include '../../includes/header.php';

?>

<div class="card">

    <div class="card-header bg-danger text-white">

        Eliminar Tienda

    </div>

    <div class="card-body">

        <h5>

            ¿Seguro que deseas eliminar la tienda?

        </h5>

        <p>

            <strong>
                <?= $tienda['nombre_tienda']; ?>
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

            <a
                href="index.php"
                class="btn btn-secondary">

                Cancelar

            </a>

        </form>

    </div>

</div>

<?php include '../../includes/footer.php'; ?>