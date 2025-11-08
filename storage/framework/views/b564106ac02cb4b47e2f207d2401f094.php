
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900"><?php echo e(__('app.products.title')); ?></h1>
    <a href="<?php echo e(url('produits/create')); ?>" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"><?php echo e(__('app.actions.add')); ?></a>
  </div>

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('app.products.search')); ?>" class="rounded-md border-gray-300">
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
    <button class="rounded-md bg-gray-800 text-white px-4 py-2"><?php echo e(__('app.actions.filter')); ?></button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200 table-agri">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="<?php echo e(request()->fullUrlWithQuery(['sort'=>'name','dir'=> request('dir')==='asc' ? 'desc':'asc'])); ?>"><?php echo e(__('app.columns.name')); ?></a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="<?php echo e(request()->fullUrlWithQuery(['sort'=>'type','dir'=> request('dir')==='asc' ? 'desc':'asc'])); ?>"><?php echo e(__('app.products.type')); ?></a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
            <a href="<?php echo e(request()->fullUrlWithQuery(['sort'=>'unit','dir'=> request('dir')==='asc' ? 'desc':'asc'])); ?>"><?php echo e(__('app.products.unit')); ?></a>
          </th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo e(__('app.products.supplier')); ?></th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if(isset($products)): ?>
          <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="px-4 py-3"><?php echo e($product->name); ?></td>
            <td class="px-4 py-3"><?php echo e($product->type === 'fertilizer' ? __('app.products.types.fertilizer') : __('app.products.types.phytosanitary')); ?></td>
            <td class="px-4 py-3"><?php echo e($product->unit); ?></td>
            <td class="px-4 py-3"><?php echo e(optional($product->supplier)->name ?? '—'); ?></td>
            <td class="px-4 py-3 text-right">
            <a href="<?php echo e(route('produits.show', ['produit'=>$product->getRouteKey()])); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3"><?php echo e(__('app.lots.view')); ?></a>
            <a href="<?php echo e(route('produits.edit', ['produit'=>$product->getRouteKey()])); ?>" class="text-indigo-600 hover:text-indigo-900 mr-3"><?php echo e(__('app.actions.edit')); ?></a>
              <form method="post" action="<?php echo e(route('produits.delete', ['produit'=>$product->getRouteKey()])); ?>" class="inline" onsubmit="return confirm('<?php echo e(__('app.actions.delete')); ?> ?')">
                <?php echo csrf_field(); ?>
                <button class="text-red-600 hover:text-red-800"><?php echo e(__('app.actions.delete')); ?></button>
              </form>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.products.none')); ?></td></tr>
          <?php endif; ?>
        <?php else: ?>
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500"><?php echo e(__('app.products.none')); ?></td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    <?php if(isset($products)): ?>
      <?php echo e($products->links()); ?>

    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/produits/index.blade.php ENDPATH**/ ?>