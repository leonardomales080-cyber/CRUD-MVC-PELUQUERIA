<div class="container mt-5">
    <h3>Registrar Nuevo Producto</h3>
    <form action="index.php?action=create" method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
        <div class="col-md-6"><input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required></div>
        <div class="col-md-6"><input type="date" name="fecha_adquisicion" class="form-control" required></div>
        <div class="col-md-6">
            <select name="estado" class="form-select">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>
        <div class="col-12"><input type="file" name="foto" class="form-control"></div>
        <button type="submit" class="btn btn-success">Guardar Producto</button>
    </form>
</div>