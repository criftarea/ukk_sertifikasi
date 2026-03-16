

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2 class="mb-4">Daftar Kelas</h2>
        <a href="<?php echo e(route('kelas.create')); ?>" class="btn btn-primary mb-3">Tambah Kelas</a>
        <?php if(session('message')): ?>
            <div class="alert alert-success">
                <?php echo e(session('message')); ?>

            </div>
        <?php endif; ?>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $kelas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($k->id_kelas); ?></td>
                        <td><?php echo e($k->nama_kelas); ?></td>
                        <td>
                            <a href="<?php echo e(route('kelas.edit', $k->id_kelas)); ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?php echo e(route('kelas.destroy', $k->id_kelas)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ukk_sertifikasi\resources\views/kelas/index.blade.php ENDPATH**/ ?>