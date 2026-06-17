<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="container mt-4">
    <h2>Inventario Peluquería</h2>
    <a href="index.php?action=create" class="btn btn-primary mb-3">Nuevo Producto</a>
    <table class="table" id="tabla">
        <thead><tr><th>Foto</th><th>Nombre</th><th>Precio</th><th>Acciones</th></tr></thead>
        <tbody>
            <?php foreach($productos as $p): ?>
            <tr>
                <td><img src="uploads/<?= $p['foto'] ?>" width="50" class="img-thumbnail"></td>
                <td><?= $p['nombre'] ?></td>
                <td>$<?= $p['precio'] ?></td>
                <td>
                    <a href="index.php?action=edit&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                    <button onclick="del(<?= $p['id'] ?>)" class="btn btn-danger btn-sm">Eliminar</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function(){ $('#tabla').DataTable(); });
        function del(id) {
            Swal.fire({title:'¿Eliminar?', icon:'warning', showCancelButton:true}).then(r=>{
                if(r.isConfirmed) window.location.href='index.php?action=delete&id='+id;
            });
        }
    </script>
</body>
</html>