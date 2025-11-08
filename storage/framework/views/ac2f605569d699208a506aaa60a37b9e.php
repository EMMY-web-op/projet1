<?php $__env->startSection('content'); ?>
  <h1 class="text-2xl font-semibold text-gray-900 mb-6"><?php echo e(__('app.products.edit')); ?></h1>
  <?php if(session('error')): ?>
    <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700"><?php echo e(session('error')); ?></div>
  <?php endif; ?>
  <?php if(session('success')): ?>
    <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700"><?php echo e(session('success')); ?></div>
  <?php endif; ?>
  <form method="post" action="<?php echo e(route('produits.update.post', ['produit'=>$product->getRouteKey()])); ?>" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <?php echo csrf_field(); ?>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.columns.name')); ?></label>
      <input name="name" value="<?php echo e(old('name', $product->name)); ?>" class="mt-1 w-full rounded-md border-gray-300" required>
      <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.products.threshold_min')); ?></label>
      <input type="number" step="0.001" min="0" name="threshold_min" value="<?php echo e(old('threshold_min', optional($product->threshold)->minimum_quantity)); ?>" class="mt-1 w-full rounded-md border-gray-300" placeholder="0">
      <?php $__errorArgs = ['threshold_min'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.products.unit')); ?></label>
      <select name="unit" class="mt-1 w-full rounded-md border-gray-300" required>
        <?php $units = ['baril','bidon','boîte','carton','cL','cm','g','ha','kg','L','m','m²','mL','mg','mm','palette','pièce','sac','tonne']; ?>
        <option value="" disabled>—</option>
        <?php $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($u); ?>" <?php if(old('unit', $product->unit)===$u): echo 'selected'; endif; ?>><?php echo e($u); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.products.supplier')); ?></label>
      <select name="supplier_id" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id=>$name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($id); ?>" <?php if(old('supplier_id', $product->supplier_id)==$id): echo 'selected'; endif; ?>><?php echo e($name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <?php $__errorArgs = ['supplier_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.products.barcode')); ?></label>
      <input name="barcode" value="<?php echo e(old('barcode', $product->barcode)); ?>" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['barcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Prix unitaire TTC</label>
      <input type="number" step="0.01" min="0" name="price_ttc" value="<?php echo e(old('price_ttc', $product->price_ttc)); ?>" class="mt-1 w-full rounded-md border-gray-300" placeholder="0.00">
      <?php $__errorArgs = ['price_ttc'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.products.description')); ?></label>
      <textarea name="description" class="mt-1 w-full rounded-md border-gray-300" rows="4"><?php echo e(old('description', $product->description)); ?></textarea>
      <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Pièces jointes (images ou PDF)</label>
      <input type="file" name="files[]" multiple accept="image/*,application/pdf" class="mt-1 w-full rounded-md border-gray-300">
      <div class="text-xs text-gray-500 mt-1">Astuce: maintenez Ctrl (Cmd sur Mac) pour sélectionner plusieurs fichiers.</div>
      <?php $__errorArgs = ['files'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <?php $__errorArgs = ['files.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <?php $files = $product->files()->latest()->get(); ?>
    <?php if($files->isNotEmpty()): ?>
    <div class="md:col-span-2">
      <div class="text-sm text-gray-700 mb-2">Pièces jointes existantes</div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="border rounded p-2 flex flex-col gap-2">
            <?php if(str_starts_with($f->mime_type ?? '', 'image/')): ?>
              <a href="<?php echo e(route('produits.files.download', $f)); ?>" class="block overflow-hidden">
                <img src="<?php echo e(asset('storage/'.$f->path)); ?>" alt="<?php echo e($f->original_name); ?>" class="w-full h-32 object-cover">
              </a>
            <?php else: ?>
              <a href="<?php echo e(route('produits.files.download', $f)); ?>" class="block text-blue-700 hover:underline">
                <?php echo e($f->original_name); ?>

              </a>
            <?php endif; ?>
            <form method="post" action="<?php echo e(route('produits.files.delete', $f)); ?>" onsubmit="return confirm('Supprimer ce fichier ?')">
              <?php echo csrf_field(); ?>
              <button class="text-red-600 text-sm hover:text-red-800">Supprimer</button>
            </form>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <?php endif; ?>
    <div class="md:col-span-2 flex items-center justify-end">
      <div class="flex gap-2">
        <a href="<?php echo e(route('produits.index')); ?>" class="btn-secondary"><?php echo e(__('app.actions.cancel')); ?></a>
        <button type="submit" class="btn-primary"><?php echo e(__('app.actions.save')); ?></button>
      </div>
    </div>
  </form>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/produits/edit.blade.php ENDPATH**/ ?>