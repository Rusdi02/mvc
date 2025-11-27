<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="/mvc-example/assets/css/bootstrap.css" />
</head>
<body>
<div class="row">
    <div class="col-md-4">&nbsp;</div>
    <div class="col-md-4">
        <h3>Edit Data Mahasiswa</h3>
        <form action="?controller=Mahasiswa&action=update" method="POST">
            <input type="hidden" name="id" value="<?php echo $rs['id']; ?>">
            <div class="form-group">
                <label>NIM:</label>
                <input type="text" name="nim" class="form-control" value="<?php echo $rs['nim']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama:</label>
                <input type="text" name="nama" class="form-control" value="<?php echo $rs['nama']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button> 
            <a href="?controller=Mahasiswa&action=show_data" class="btn btn-secondary">Batal</a>
        </form>
    </div>
    <div class="col-md-4">&nbsp;</div>
</div>
</body>
</html>