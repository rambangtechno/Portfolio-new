<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manajemen Proyek</h2>
            <a href="/admin/tambah" class="btn btn-primary">Tambah Proyek Baru</a>
        </div>

        <table class="table table-white table-striped shadow-sm">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($projects as $p): ?>
                <tr>
                    <td><?= $p['judul'] ?></td>
                    <td><?= substr($p['deskripsi'], 0, 50) ?>...</td>
                    <td>
                        <a href="/admin/hapus/<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="/" class="btn btn-link">← Lihat Website</a>
    </div>
</body>
</html>