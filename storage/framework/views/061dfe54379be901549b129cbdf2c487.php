<?php $__env->startSection('content'); ?>
  <h1 class="text-2xl font-semibold text-gray-900 mb-6"><?php echo e(__('app.suppliers.new')); ?></h1>
  <form method="post" action="<?php echo e(route('fournisseurs.store')); ?>" enctype="multipart/form-data" class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
    <?php echo csrf_field(); ?>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.columns.name')); ?></label>
      <input name="name" value="<?php echo e(old('name')); ?>" class="mt-1 w-full rounded-md border-gray-300" required>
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
      <label class="block text-sm font-medium text-gray-700">Spécialité</label>
      <select name="specialty" class="mt-1 w-full rounded-md border-gray-300">
        <option value="">—</option>
        <option value="fertilizer" <?php if(old('specialty')==='fertilizer'): echo 'selected'; endif; ?>>Fertilisant</option>
        <option value="phytosanitary" <?php if(old('specialty')==='phytosanitary'): echo 'selected'; endif; ?>>Phytosanitaire</option>
        <option value="both" <?php if(old('specialty')==='both'): echo 'selected'; endif; ?>>Les deux</option>
      </select>
      <?php $__errorArgs = ['specialty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Site web</label>
      <input name="website" value="<?php echo e(old('website')); ?>" placeholder="https://exemple.com" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['website'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700">Brochures (images ou PDF)</label>
      <input type="file" name="brochures[]" multiple accept="image/*,application/pdf" class="mt-1 w-full rounded-md border-gray-300">
      <div class="text-xs text-gray-500 mt-1">Astuce: maintenez Ctrl (Cmd) pour sélectionner plusieurs fichiers (max 10).</div>
      <?php $__errorArgs = ['brochures'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <?php $__errorArgs = ['brochures.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.suppliers.contact')); ?></label>
      <input name="contact_name" value="<?php echo e(old('contact_name')); ?>" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['contact_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.suppliers.phone')); ?></label>
      <input name="phone" value="<?php echo e(old('phone')); ?>" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.suppliers.email')); ?></label>
      <input name="email" type="email" value="<?php echo e(old('email')); ?>" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.suppliers.address')); ?></label>
      <input name="address" value="<?php echo e(old('address')); ?>" class="mt-1 w-full rounded-md border-gray-300">
      <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2">
      <label class="block text-sm font-medium text-gray-700"><?php echo e(__('app.suppliers.notes')); ?></label>
      <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-gray-300"><?php echo e(old('notes')); ?></textarea>
      <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-sm text-red-600"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="md:col-span-2 flex items-center justify-end gap-2">
      <a href="<?php echo e(route('fournisseurs.index')); ?>" class="px-4 py-2 rounded-md border border-gray-300"><?php echo e(__('app.actions.cancel')); ?></a>
      <button class="px-4 py-2 rounded-md bg-indigo-600 text-white"><?php echo e(__('app.actions.save')); ?></button>
    </div>
  </form>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/fournisseurs/create.blade.php ENDPATH**/ ?>