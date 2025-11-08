<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e($product->name); ?></h1>
    <div class="flex gap-2">
      <a href="<?php echo e(route('produits.edit', ['produit'=>$product->getRouteKey()])); ?>" class="btn-primary text-sm"><?php echo e(__('app.actions.edit')); ?></a>
      <form method="post" action="<?php echo e(route('produits.delete', ['produit'=>$product->getRouteKey()])); ?>" onsubmit="return confirm('Supprimer ce produit ?')">
        <?php echo csrf_field(); ?>
        <button class="px-3 py-2 rounded-md bg-red-600 text-white text-sm"><?php echo e(__('app.actions.delete')); ?></button>
      </form>
    </div>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.products.unit')); ?></div>
      <div class="text-gray-900"><?php echo e($product->unit); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.products.supplier')); ?></div>
      <div class="text-gray-900"><?php echo e(optional($product->supplier)->name ?? '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500">Prix unitaire TTC</div>
      <div class="text-gray-900"><?php echo e($product->price_ttc !== null ? number_format($product->price_ttc, 2) . ' / ' . $product->unit : '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.products.barcode')); ?></div>
      <div class="text-gray-900"><?php echo e($product->barcode ?? '—'); ?></div>
    </div>
    <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4">
      <div class="text-sm text-gray-500"><?php echo e(__('app.products.threshold_min')); ?></div>
      <?php $th = $product->threshold; ?>
      <div class="text-gray-900"><?php echo e($th ? number_format($th->minimum_quantity, 3) . ' ' . $th->unit : '—'); ?></div>
    </div>
  </div>
  <?php if($product->description): ?>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-1"><?php echo e(__('app.products.description')); ?></div>
    <div class="text-gray-800"><?php echo e($product->description); ?></div>
  </div>
  <?php endif; ?>

  <?php $files = $product->files()->latest()->get(); ?>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3">Pièces jointes</div>
    <?php if($files->isEmpty()): ?>
      <div class="text-gray-500">—</div>
    <?php else: ?>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(str_starts_with($f->mime_type ?? '', 'image/')): ?>
            <a href="<?php echo e(route('produits.files.download', $f)); ?>" class="block border rounded overflow-hidden">
              <img src="<?php echo e(asset('storage/'.$f->path)); ?>" alt="<?php echo e($f->original_name); ?>" class="w-full h-32 object-cover">
            </a>
          <?php else: ?>
            <a href="<?php echo e(route('produits.files.download', $f)); ?>" class="block p-3 border rounded text-blue-700 hover:underline">
              <?php echo e($f->original_name); ?>

            </a>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    <?php endif; ?>
  </div>

  <?php $lots = $product->lots()->latest('entry_date')->get(); ?>
  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-4 mt-4">
    <div class="text-sm text-gray-500 mb-3"><?php echo e(__('app.nav.lots')); ?></div>
    <?php if($lots->isEmpty()): ?>
      <div class="text-gray-500"><?php echo e(__('app.lots.none')); ?></div>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.number')); ?></th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.entry_date')); ?></th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.expiry_date')); ?></th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.lots.remaining')); ?></th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <?php $__currentLoopData = $lots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="px-4 py-2"><?php echo e($lot->lot_number); ?></td>
              <td class="px-4 py-2"><?php echo e(optional($lot->entry_date)->format('Y-m-d') ?? '—'); ?></td>
              <td class="px-4 py-2"><?php echo e(optional($lot->expiration_date)->format('Y-m-d') ?? '—'); ?></td>
              <td class="px-4 py-2"><?php echo e(number_format($lot->quantity_remaining, 3)); ?> <?php echo e($lot->unit); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/produits/show.blade.php ENDPATH**/ ?>