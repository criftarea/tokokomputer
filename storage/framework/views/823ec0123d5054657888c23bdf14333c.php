ubah
<form method="POST" action="<?php echo e(route('guru.simpan', $guru->nip)); ?>">
    <?php echo csrf_field(); ?> 
    <?php echo method_field('PUT'); ?>
    NIP:
    <input type="text" name="nip" required value="<?php echo e(old('nip', $guru->nip)); ?>">
    <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <?php echo e($message); ?> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <br>
    Nama:
    <input type="text" name="nama" required value="<?php echo e(old('nama', $guru->nama)); ?>">
    <br>
    Alamat:
    <textarea name="alamat"><?php echo e(old('alamat', $guru->alamat)); ?></textarea>
    <br>
    Status:
    <select name="status" required>
        <option value="">Pilih</option>
        <option value="Tetap"     <?php echo e($guru->status == 'Tetap' ? 'selected' : ''); ?>>Tetap</option>
        <option value="Full Time" <?php echo e($guru->status == 'Full Time' ? 'selected' : ''); ?>>Full Time</option>
        <option value="Part Time" <?php echo e($guru->status == 'Part Time' ? 'selected' : ''); ?>>Part Time</option>
  </select>
  <br>
  <button type="submit">Simpan</button>
  <a href="<?php echo e(route('guru.tampil')); ?>">Kembali</a>
</form><?php /**PATH C:\xampp\htdocs\prodi\resources\views/guru/ubah.blade.php ENDPATH**/ ?>