
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6 no-print">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.nav.movements')); ?></h1>
    <div class="flex gap-2 no-print">
      <?php if(empty($readOnly)): ?>
        <a href="<?php echo e(url('mouvements/create')); ?>" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"><?php echo e(__('app.actions.add')); ?></a>
      <?php endif; ?>
      <?php if(!empty($readOnly) && $readOnly): ?>
        <a href="<?php echo e(route('exports.mouvements')); ?>" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Exporter Excel</a>
        <a href="<?php echo e(route('mouvements.export')); ?>" class="hidden">Alt</a>
        <button onclick="window.print()" class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-200">Imprimer</button>
        <button onclick="downloadPdf()" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Télécharger PDF</button>
      <?php endif; ?>
    </div>
  </div>

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <select name="product_id" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.actions.filter')); ?> <?php echo e(__('app.columns.product')); ?></option>
      <?php if(isset($products)): ?>
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(request('product_id')==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <select name="direction" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.columns.type')); ?></option>
      <option value="in" <?php if(request('direction')==='in'): echo 'selected'; endif; ?>><?php echo e(__('app.movements.in')); ?></option>
      <option value="out" <?php if(request('direction')==='out'): echo 'selected'; endif; ?>><?php echo e(__('app.movements.out')); ?></option>
      <option value="initial" <?php if(request('direction')==='initial'): echo 'selected'; endif; ?>>Initiale</option>
    </select>
    <select name="client_id" class="rounded-md border-gray-300">
      <option value="">Client</option>
      <?php if(isset($clients)): ?>
        <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(request('client_id')==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <select name="culture" class="rounded-md border-gray-300">
      <option value="">Culture</option>
      <?php if(isset($cultures)): ?>
        <?php $__currentLoopData = $cultures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $culture): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($culture); ?>" <?php if(request('culture')==$culture): echo 'selected'; endif; ?>><?php echo e($culture); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <div>
      <label class="block text-xs text-gray-600 mb-1">De</label>
      <input type="date" name="from" value="<?php echo e(request('from')); ?>" class="rounded-md border-gray-300 w-full">
    </div>
    <div>
      <label class="block text-xs text-gray-600 mb-1">À</label>
      <input type="date" name="to" value="<?php echo e(request('to')); ?>" class="rounded-md border-gray-300 w-full">
    </div>
    <select name="user_id" class="rounded-md border-gray-300">
      <option value=""><?php echo e(__('app.columns.user')); ?></option>
      <?php if(isset($users)): ?>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(request('user_id')==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </select>
    <button class="rounded-md bg-gray-800 text-white px-4 py-2"><?php echo e(__('app.actions.filter')); ?></button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden print-area">
    <!-- En-tête impression: date à gauche, logo à droite -->
    <div class="pdf-header" style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #e5e7eb">
      <div style="font-size:12px;color:#6b7280"><?php echo e(now()->format('Y-m-d H:i')); ?></div>
      <div class="print-logo" style="height:40px;line-height:0"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.date')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.product')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.lot')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.type')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.quantity')); ?></th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix total</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.columns.user')); ?></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if(isset($mouvements)): ?>
          <?php $__empty_1 = true; $__currentLoopData = $mouvements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="px-4 py-3"><?php echo e(optional($m->movement_date)->format('Y-m-d') ?? $m->created_at->format('Y-m-d')); ?></td>
            <td class="px-4 py-3"><?php echo e(optional($m->product)->name); ?></td>
            <td class="px-4 py-3"><?php echo e(optional($m->lot)->lot_number ?? '—'); ?></td>
            <td class="px-4 py-3">
              <?php if($m->direction==='in'): ?> <?php echo e(__('app.movements.in')); ?>

              <?php elseif($m->direction==='out'): ?> <?php echo e(__('app.movements.out')); ?>

              <?php else: ?> Initiale <?php endif; ?>
            </td>
            <td class="px-4 py-3"><?php echo e($m->quantity); ?> <?php echo e($m->unit); ?></td>
            <td class="px-4 py-3">
              <?php $price = $m->product ? $m->product->price_ttc : 0; ?>
              <?php if($price > 0): ?>
                <?php echo e(number_format($price, 2, ',', ' ')); ?> DH
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
            <td class="px-4 py-3">
              <?php 
                $price = $m->product ? $m->product->price_ttc : 0;
                $quantity = $m->quantity;
                $totalPrice = $price * $quantity;
              ?>
              <?php if($price > 0): ?>
                <?php echo e(number_format($totalPrice, 2, ',', ' ')); ?> DH
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
            <td class="px-4 py-3"><?php echo e(optional($m->user)->name ?? '—'); ?></td>
            <?php if(empty($readOnly)): ?>
            <td class="px-4 py-3 text-right">
                <a href="<?php echo e(route('mouvements.show', $m)); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3"><?php echo e(__('app.lots.view')); ?></a>
                <a href="<?php echo e(route('mouvements.edit', $m)); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3"><?php echo e(__('app.actions.edit')); ?></a>
                <form method="post" action="<?php echo e(route('mouvements.delete', ['mouvement'=>$m->getRouteKey()])); ?>" class="inline" onsubmit="return confirm('<?php echo e(__('app.movements.confirm_delete')); ?>')">
                  <?php echo csrf_field(); ?>
                  <button class="text-red-600 hover:text-red-800"><?php echo e(__('app.actions.delete')); ?></button>
                </form>
              </td>
            <?php else: ?>
              <td class="px-4 py-3 text-right no-print"></td>
            <?php endif; ?>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.movements.none')); ?></td></tr>
          <?php endif; ?>
        <?php else: ?>
          <tr><td colspan="9" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.movements.none')); ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    <?php if(isset($mouvements)): ?>
      <?php echo e($mouvements->links()); ?>

    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/mouvements/index.blade.php ENDPATH**/ ?>