<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6 no-print">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.stock.overview')); ?></h1>
    <div class="flex gap-2">
      <a href="<?php echo e(route('stock.export.csv')); ?>?<?php echo e(http_build_query(request()->query())); ?>" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Exporter Excel</a>
      <button type="button" onclick="window.print()" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Imprimer</button>
      <button type="button" onclick="downloadPdf('stock.pdf')" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Télécharger PDF</button>
    </div>
  </div>
  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-6 gap-3">
    <select name="type" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.products.type')); ?></option>
      <option value="fertilizer" <?php if(request('type')==='fertilizer'): echo 'selected'; endif; ?>><?php echo e(__('app.products.types.fertilizer')); ?></option>
      <option value="phytosanitary" <?php if(request('type')==='phytosanitary'): echo 'selected'; endif; ?>><?php echo e(__('app.products.types.phytosanitary')); ?></option>
    </select>
    <select name="supplier_id" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.products.supplier')); ?></option>
      <?php if(isset($suppliers)): ?>
        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(request('supplier_id')==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <div>
      <label class="block text-xs text-gray-600 mb-1">Péremption De</label>
      <input type="date" name="expiry_from" value="<?php echo e(request('expiry_from')); ?>" class="rounded-md border-gray-300 w-full">
    </div>
    <div>
      <label class="block text-xs text-gray-600 mb-1">À</label>
      <input type="date" name="expiry_to" value="<?php echo e(request('expiry_to')); ?>" class="rounded-md border-gray-300 w-full">
    </div>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2"><?php echo e(__('app.actions.filter')); ?></button>
  </form>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden print-area">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.product')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.nav.suppliers')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock total</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.products.threshold_min')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alerte</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="<?php echo e($r['isLow'] ? 'bg-red-50' : ''); ?>">
          <td class="px-4 py-3"><?php echo e($r['product']->name); ?></td>
          <td class="px-4 py-3"><?php echo e(optional($r['product']->supplier)->name ?? '—'); ?></td>
          <td class="px-4 py-3"><?php echo e(number_format($r['total'], 3)); ?> <?php echo e($r['unit']); ?></td>
          <td class="px-4 py-3"><?php echo e($r['threshold'] !== null ? number_format($r['threshold'], 3) . ' ' . $r['unit'] : '—'); ?></td>
          <td class="px-4 py-3">
            <?php if($r['isLow']): ?>
              <span class="inline-flex items-center rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800">Bas</span>
            <?php else: ?>
              <span class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">OK</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.products.none')); ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
<?php $__env->stopSection(); ?>








<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/stock/overview.blade.php ENDPATH**/ ?>