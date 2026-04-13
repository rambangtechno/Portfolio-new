<!DOCTYPE html>
<html>
<head>
    <title>Tambah Proyek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow-sm mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <h3>Tambah Proyek</h3>
                <form action="/admin/simpan" method="post">
                    <div class="mb-3">
                        <label>Judul Proyek</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Link GitHub</label>
                        <input type="url" name="link_github" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-success">Simpan Proyek</button>
                    <a href="/admin" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>