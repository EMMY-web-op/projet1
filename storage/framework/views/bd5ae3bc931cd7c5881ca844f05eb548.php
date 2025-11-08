
<?php $__env->startSection('content'); ?>
  <h1 class="text-2xl font-semibold text-gray-900 mb-6"><?php echo e(__('app.lots.edit')); ?></h1>
  <form method="post" action="<?php echo e(route('lots.update', $lot)); ?>" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <!-- Colonne gauche: dates et n° de lot -->
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.lots.number')); ?></label>
        <input value="<?php echo e($lot->lot_number); ?>" class="mt-1 w-full rounded-md border-gray-300 bg-gray-100" disabled>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.lots.entry_date')); ?></label>
        <input name="entry_date" type="date" value="<?php echo e(old('entry_date', optional($lot->entry_date)->format('Y-m-d'))); ?>" class="mt-1 w-full rounded-md border-gray-300">
        <?php $__errorArgs = ['entry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.lots.expiry_date')); ?></label>
        <input name="expiration_date" type="date" value="<?php echo e(old('expiration_date', optional($lot->expiration_date)->format('Y-m-d'))); ?>" class="mt-1 w-full rounded-md border-gray-300">
        <?php $__errorArgs = ['expiration_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
    </div>

    <!-- Colonne droite: infos produit (sans quantités) -->
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.lots.product')); ?></label>
        <select name="product_id" class="mt-1 w-full rounded-md border-gray-300" required>
          <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($id); ?>" <?php if($lot->product_id==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      </div>
      <div class="text-sm text-gray-600">L'unité et le fournisseur suivront automatiquement le produit.</div>
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="<?php echo e(route('lots.show', $lot)); ?>" class="px-4 py-2 rounded-md border border-gray-300"><?php echo e(__('app.actions.cancel')); ?></a>
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white"><?php echo e(__('app.actions.save')); ?></button>
    </div>
  </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/lots/edit.blade.php ENDPATH**/ ?>