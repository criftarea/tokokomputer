
	<?php $__env->startSection('konten2'); ?>
<br>
<h2>Data Toko Komputer</h2>
<a href="<?php echo e(route('tokokomputer.tambah')); ?>" title="Tambah Data" 
class="btn btn-primary btn-sm mb-2">
<i class="fa fa-plus"></i> Tambah Stok Barang</a>
<table class="table table-bordered table-hover" id="example"> 
    <thead class="thead-dark">
        <tr>
            <th>Kode</th>
            <th>Merek</th>
            <th>Tipe</th>
            <th>Spesifikasi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
<tbody>
        <?php $__currentLoopData = $tokokomputer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
        <td><?php echo e($d->kode); ?></td>
        <td><?php echo e($d->merek); ?></td>
        <td><?php echo e($d->tipe); ?></td>
        <td><?php echo e($d->spesifikasi); ?></td>
        <td><?php echo e($d->harga); ?></td>
        <td><?php echo e($d->stok); ?></td>

        <td>
            <form onsubmit="return confirm('Yakin hapus data?');" method="POST" action="<?php echo e(route('tokokomputer.hapus', $d->kode)); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <a href="<?php echo e(route('tokokomputer.edit', $d->kode)); ?>" 
                    class="btn btn-success btn-sm mb-2" title="Edit Data">
                    <i class="fa fa-edit"></i> Edit</a>
                
            </form>
        </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</tbody>
</table>
<script src="https://kit.fontawesome.com/a076d05399.js"></script>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>


<?php if(session('status')): ?>
	<script>
		Swal.fire({
		title: "<?php echo e(session('status')['judul']); ?>",
		text: "<?php echo e(session('status')['pesan']); ?>",
		icon: "<?php echo e(session('status')['icon']); ?>"
		});
	</script>
	<?php endif; ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.menu2', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\tokokomputer\resources\views/tokokomputer/tampil.blade.php ENDPATH**/ ?>