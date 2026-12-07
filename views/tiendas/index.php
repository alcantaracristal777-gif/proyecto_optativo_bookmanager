<?php

require '../../config/Database.php';
require '../../models/Tienda.php';

$db = (new Database())->connect();

$tiendaModel = new Tienda($db);

$tiendas = $tiendaModel->getAll();

include '../../includes/header.php';

?>

<h2>Listado de Tiendas</h2>

<a
href="crear.php"
class="btn btn-success mb-3">

Nueva Tienda

</a>

<table class="table table-hover table-striped align-middle">
<thead>

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Ciudad</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php foreach($tiendas as $tienda): ?>

<tr>

<td><?= $tienda['id_tienda'] ?></td>

<td><?= $tienda['nombre_tienda'] ?></td>

<td><?= $tienda['ciudad'] ?></td>

<td><?= $tienda['estado'] ?></td>

<td>

<a
href="editar.php?id=<?= $tienda['id_tienda'] ?>"
class="btn btn-warning">

Editar

</a>

<a
href="eliminar.php?id=<?= $tienda['id_tienda'] ?>"
class="btn btn-danger">

Eliminar

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php include '../../includes/footer.php'; ?>