<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold"><?php echo e(__('app.users_mgmt.title')); ?></h1>
    <a href="<?php echo e(route('users.create')); ?>" class="btn-primary rounded px-3 py-2 text-sm"><?php echo e(__('app.users_mgmt.new')); ?></a>
  </div>
  <?php if(session('status')): ?>
    <div class="mb-4 text-sm text-green-700"><?php echo e(session('status')); ?></div>
  <?php endif; ?>
  <div class="bg-white rounded-lg shadow">
    <table class="w-full text-sm">
      <thead>
        <tr class="border-b">
          <th class="text-left p-3"><?php echo e(__('app.users_mgmt.name')); ?></th>
          <th class="text-left p-3"><?php echo e(__('app.users_mgmt.email')); ?></th>
          <th class="text-left p-3"><?php echo e(__('app.users_mgmt.role')); ?></th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr class="border-b">
            <td class="p-3"><?php echo e($user->name); ?></td>
            <td class="p-3"><?php echo e($user->email); ?></td>
            <td class="p-3"><?php echo e($user->role); ?></td>
            <td class="p-3 text-right">
              <a href="<?php echo e(route('users.edit', $user)); ?>" class="link-primary hover:underline"><?php echo e(__('app.actions.edit')); ?></a>
              <?php if(auth()->id() !== $user->id): ?>
              <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>" class="inline ml-3" onsubmit="return confirm('<?php echo e(__('app.users_mgmt.confirm_delete')); ?>')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="text-red-600 hover:underline"><?php echo e(__('app.actions.delete')); ?></button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4"><?php echo e($users->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/users/index.blade.php ENDPATH**/ ?>