
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.nav.movements')); ?></h1>
    <div class="flex gap-2 no-print">
      <a href="<?php echo e(route('mouvements.edit', $movement)); ?>" class="px-3 py-2 rounded-md bg-indigo-600 text-white text-sm"><?php echo e(__('app.actions.edit')); ?></a>
      <form method="POST" action="<?php echo e(route('mouvements.delete', ['mouvement'=>$movement->getRouteKey()])); ?>" onsubmit="return confirm('<?php echo e(__('app.movements.confirm_delete')); ?>')">
        <?php echo csrf_field(); ?>
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm"><?php echo e(__('app.actions.delete')); ?></button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.date')); ?></div>
      <div class="text-gray-900"><?php echo e(optional($movement->movement_date)->format('Y-m-d') ?? optional($movement->created_at)->format('Y-m-d')); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.product')); ?></div>
      <div class="text-gray-900"><?php echo e(optional($movement->product)->name ?? '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.lot')); ?></div>
      <div class="text-gray-900"><?php echo e(optional($movement->lot)->lot_number ?? '—'); ?></div>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.expiry')); ?></div>
      <div class="text-gray-900"><?php echo e(optional(optional($movement->lot)->expiration_date)->format('Y-m-d') ?? '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.type')); ?></div>
      <div class="text-gray-900"><?php echo e($movement->direction === 'in' ? __('app.movements.in') : __('app.movements.out')); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.quantity')); ?></div>
      <div class="text-gray-900"><?php echo e($movement->quantity); ?> <?php echo e($movement->unit); ?></div>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.columns.user')); ?></div>
      <div class="text-gray-900"><?php echo e(optional($movement->user)->name ?? '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 md:col-span-2">
      <div class="text-sm text-gray-500">Intitulé</div>
      <div class="text-gray-900"><?php echo e($movement->intended_use ?? '—'); ?></div>
    </div>
  </div>
  <?php if(!empty($movement->notes)): ?>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-1">Notes</div>
    <div class="text-gray-800"><?php echo e($movement->notes); ?></div>
  </div>
  <?php endif; ?>
<?php $__env->stopSection(); ?>










<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/mouvements/show.blade.php ENDPATH**/ ?>