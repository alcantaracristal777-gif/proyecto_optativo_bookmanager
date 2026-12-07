<?php

require '../../config/Database.php';
require '../../models/Titulo.php';

$db = (new Database())->connect();

$model = new Titulo($db);

$titulos = $model->getAll();

include '../../includes/header.php';

?>

<h2>Listado de Títulos</h2>

<a href="crear.php" class="btn btn-success mb-3">
    Nuevo Título
</a>

<table class="table table-hover table-striped align-middle">

<thead>

<tr>

<th>ID</th>
<th>Título</th>
<th>Tipo</th>
<th>Editorial</th>
<th>Precio</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php foreach($titulos as $titulo): ?>

<tr>

<td><?= $titulo['id_titulo'] ?></td>
<td><?= $titulo['titulo'] ?></td>
<td><?= $titulo['tipo'] ?></td>
<td><?= $titulo['nombre_pub'] ?></td>
<td><?= $titulo['precio'] ?></td>

<td>

<a
href="editar.php?id=<?= $titulo['id_titulo'] ?>"
class="btn btn-warning">

Editar

</a>

<a
href="eliminar.php?id=<?= $titulo['id_titulo'] ?>"
class="btn btn-danger">

Eliminar

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php include '../../includes/footer.php'; ?>