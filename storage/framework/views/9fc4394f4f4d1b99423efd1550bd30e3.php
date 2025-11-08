
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.lots.detail')); ?></h1>
    <div class="flex gap-2">
      <a href="<?php echo e(route('lots.edit', $lot)); ?>" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm"><?php echo e(__('app.actions.edit')); ?></a>
      <form method="post" action="<?php echo e(route('lots.destroy', $lot)); ?>" onsubmit="return confirm('<?php echo e(__('app.lots.confirm_delete')); ?>')">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm"><?php echo e(__('app.actions.delete')); ?></button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Gauche: dates et lot -->
    <div class="space-y-4">
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.lots.number')); ?></div>
        <div class="text-gray-900"><?php echo e($lot->lot_number); ?></div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.lots.entry_date')); ?></div>
        <div class="text-gray-900"><?php echo e(optional($lot->entry_date)->format('Y-m-d') ?? '—'); ?></div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.lots.expiry_date')); ?></div>
        <div class="text-gray-900"><?php echo e(optional($lot->expiration_date)->format('Y-m-d') ?? '—'); ?></div>
      </div>
    </div>
    <!-- Droite: infos produit et quantités -->
    <div class="space-y-4">
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.lots.product')); ?></div>
        <div class="text-gray-900"><?php echo e(optional($lot->product)->name); ?></div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.nav.suppliers')); ?></div>
        <div class="text-gray-900"><?php echo e(optional($lot->supplier)->name ?? '—'); ?></div>
      </div>
      <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
        <div class="text-sm text-gray-500"><?php echo e(__('app.lots.remaining')); ?></div>
        <div class="text-gray-900"><?php echo e($lot->quantity_remaining); ?> <?php echo e($lot->unit); ?></div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/lots/show.blade.php ENDPATH**/ ?>