<h2>Tambah Mahasiswa</h2>
<form method="post" action="<?= base_url('mahasiswa/simpan') ?>">
    Nama : <input type="text" name="nama"><br>
    NIM : <input type="text" name="nim"><br>
    Jurusan : <input type="text" name="jurusan"><br>
    Email : <input type="text" name="email"><br>
    <button type="submit">Simpan</button>
</form>