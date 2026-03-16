
	<?php $__env->startSection('konten'); ?>
Form Tambah Data
<form method="POST" action="<?php echo e(route('siswa.store')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
NIS :
<input type="text" name="nis" required>
<br>
Nama Siswa :
<input type="text" name="nama" required>
<br>
Alamat :
<textarea name="alamat"></textarea>
<br>
Tanggal_lahir :
<input type="date" name="tanggal_lahir">
<br>
Jenis_kelamin :
<select name="jk" required>
    <option value="">Pilih</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select>
<br>
    Prodi :
    <select name="prodi">
        <option value="">Pilih</option>
        <option value="DKV">DKV</option>
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="ANIMASI">ANIMASI</option>
    </select>
    <br/><br/>
<button type="submit">Simpan Data</button>
<a href="<?php echo e(route('siswa.index')); ?>">Kembali</a>
</form> 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\prodi\resources\views/siswa/form_tambah.blade.php ENDPATH**/ ?>