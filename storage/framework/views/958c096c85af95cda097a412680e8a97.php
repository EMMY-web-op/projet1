

<?php $__env->startSection('content'); ?>
  <h1 class="text-xl font-semibold mb-4"><?php echo e(__('app.users_mgmt.create')); ?></h1>
  <form method="POST" action="<?php echo e(route('users.store')); ?>" class="bg-white rounded-lg shadow p-6 max-w-lg">
    <?php echo csrf_field(); ?>
    <div class="mb-4">
      <label class="block text-sm mb-1"><?php echo e(__('app.users_mgmt.name')); ?></label>
      <input name="name" value="<?php echo e(old('name')); ?>" class="w-full border rounded px-3 py-2" required />
      <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1"><?php echo e(__('app.users_mgmt.email')); ?></label>
      <input name="email" type="email" value="<?php echo e(old('email')); ?>" class="w-full border rounded px-3 py-2" required />
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1"><?php echo e(__('app.users_mgmt.role')); ?></label>
      <select name="role" class="w-full border rounded px-3 py-2" required>
        <option value="user" <?php echo e(old('role')==='user'?'selected':''); ?>><?php echo e(__('app.nav.users')); ?></option>
        <option value="admin" <?php echo e(old('role')==='admin'?'selected':''); ?>>Administrateur</option>
      </select>
      <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="mb-4">
      <label class="block text-sm mb-1"><?php echo e(__('app.users_mgmt.password')); ?></label>
      <input name="password" type="password" class="w-full border rounded px-3 py-2" required />
      <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="mb-6">
      <label class="block text-sm mb-1"><?php echo e(__('app.users_mgmt.password_confirm')); ?></label>
      <input name="password_confirmation" type="password" class="w-full border rounded px-3 py-2" required />
    </div>
    <div class="flex items-center justify-end gap-2 mt-2">
      <a href="<?php echo e(route('users.index')); ?>" class="btn-secondary"><?php echo e(__('app.actions.cancel')); ?></a>
      <button type="submit" class="btn-primary"><?php echo e(__('app.actions.add')); ?></button>
    </div>
  </form>
<?php $__env->stopSection(); ?>




<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/users/create.blade.php ENDPATH**/ ?>