

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="mb-4">Edit Kelas</h2>
    <form action="<?php echo e(route('kelas.update', $kelas)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-3">
            <label for="id_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="id_kelas" name="id_kelas" value="<?php echo e($kelas->id_kelas); ?>">
        </div>
        <div>
            <label for="nama_kelas" class="form-label">Nama Kelas</label>
            <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="<?php echo e($kelas->nama_kelas); ?>">
        </div>
        <br>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo e(route('kelas.index')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ukk_sertifikasi\resources\views/kelas/edit.blade.php ENDPATH**/ ?>