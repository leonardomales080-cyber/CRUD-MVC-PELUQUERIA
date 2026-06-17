<form action="index.php?action=save" method="POST" enctype="multipart/form-data" class="container mt-4">
    <input type="hidden" name="id" value="<?= $prod['id'] ?? '' ?>">
    <input type="hidden" name="foto_actual" value="<?= $prod['foto'] ?? '' ?>">
    <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control" value="<?= $prod['nombre'] ?? '' ?>" required></div>
    <div class="mb-3"><label>Precio</label><input type="number" step="0.01" name="precio" class="form-control" value="<?= $prod['precio'] ?? '' ?>" required></div>
    <div class="mb-3"><label>Fecha</label><input type="date" name="fecha_adquisicion" class="form-control" value="<?= $prod['fecha_adquisicion'] ?? '' ?>" required></div>
    <div class="mb-3"><label>Estado</label><select name="estado" class="form-control"><option value="1">Activo</option><option value="0">Inactivo</option></select></div>
    <div class="mb-3"><label>Foto</label><input type="file" name="foto" class="form-control"></div>
    <button type="submit" class="btn btn-success">Guardar</button>
</form>