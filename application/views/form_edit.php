<h2>Edit Mahasiswa</h2>
<form method="post" action="<?= base_url('mahasiswa/update/' . $mhs->id) ?>">
    Nama : <input type="text" name="nama" value="<?= $mhs->nama ?>"><br>
    NIM : <input type="text" name="nim" value="<?= $mhs->nim ?>"><br>
    Jurusan : <input type="text" name="jurusan" value="<?= $mhs->jurusan ?>"><br>
    Email : <input type="text" name="email" value="<?= $mhs->email ?>"><br>
    <button type="submit">Update</button>
</form>