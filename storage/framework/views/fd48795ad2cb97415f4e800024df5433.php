
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.lots.title')); ?></h1>
    <a href="<?php echo e(url('lots/create')); ?>" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"><?php echo e(__('app.actions.add')); ?></a>
  </div>
  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <select name="product_id" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.lots.product')); ?></option>
      <?php if(isset($products)): ?>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(request('product_id')==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <select name="expiry" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.lots.expiry')); ?></option>
      <option value="soon" <?php if(request('expiry')==='soon'): echo 'selected'; endif; ?>><?php echo e(__('app.lots.soon_expiring')); ?></option>
      <option value="expired" <?php if(request('expiry')==='expired'): echo 'selected'; endif; ?>><?php echo e(__('app.lots.expired')); ?></option>
    </select>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2"><?php echo e(__('app.actions.filter')); ?></button>
  </form>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.product')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.lot')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.entry')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.expiry')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.remaining')); ?></th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if(isset($lots)): ?>
          <?php $__empty_1 = true; $__currentLoopData = $lots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="px-4 py-3"><?php echo e(optional($lot->product)->name); ?></td>
            <td class="px-4 py-3"><?php echo e($lot->lot_number); ?></td>
            <td class="px-4 py-3"><?php echo e(optional($lot->entry_date)->format('Y-m-d') ?? '—'); ?></td>
            <td class="px-4 py-3"><?php echo e(optional($lot->expiration_date)->format('Y-m-d') ?? '—'); ?></td>
            <td class="px-4 py-3"><?php echo e($lot->quantity_remaining); ?> <?php echo e($lot->unit); ?></td>
            <td class="px-4 py-3 text-right"><a href="<?php echo e(route('lots.show', $lot)); ?>" class="text-indigo-600 hover:text-indigo-900"><?php echo e(__('app.lots.view')); ?></a></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.lots.none')); ?></td></tr>
          <?php endif; ?>
        <?php else: ?>
          <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.lots.none')); ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    <?php if(isset($lots)): ?>
      <?php echo e($lots->links()); ?>

    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/lots/index.blade.php ENDPATH**/ ?>