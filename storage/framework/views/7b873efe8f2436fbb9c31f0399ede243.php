<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-semibold">Messages</h1>
    <a href="<?php echo e(route('messages.create')); ?>" class="btn-primary rounded px-3 py-2 text-sm">Nouveau</a>
  </div>
  <?php if(session('status')): ?>
    <div class="mb-4 text-sm text-green-700"><?php echo e(session('status')); ?></div>
  <?php endif; ?>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-lg shadow">
      <div class="px-4 py-3 border-b font-semibold">Reçus</div>
      <ul>
        <?php $__currentLoopData = $inbox; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="px-4 py-3 border-b">
            <a class="hover:underline" href="<?php echo e(route('messages.show', $m)); ?>"><?php echo e($m->subject ?: '(Sans objet)'); ?></a>
            <div class="text-xs text-gray-600">De: <?php echo e(optional($m->sender)->name); ?> • <?php echo e(optional($m->created_at)->diffForHumans()); ?></div>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
      <div class="p-3"><?php echo e($inbox->links()); ?></div>
    </div>
    <div class="bg-white rounded-lg shadow">
      <div class="px-4 py-3 border-b font-semibold">Envoyés</div>
      <ul>
        <?php $__currentLoopData = $sent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li class="px-4 py-3 border-b flex items-center justify-between">
            <div>
              <a class="hover:underline" href="<?php echo e(route('messages.show', $m)); ?>"><?php echo e($m->subject ?: '(Sans objet)'); ?></a>
              <div class="text-xs text-gray-600">À: <?php echo e(optional($m->recipient)->name); ?> • <?php echo e(optional($m->created_at)->diffForHumans()); ?></div>
            </div>
            <form method="POST" action="<?php echo e(route('messages.destroy', $m)); ?>" onsubmit="return confirm('Supprimer ce message ?')">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="text-red-600 hover:underline text-sm">Supprimer</button>
            </form>
          </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
      <div class="p-3"><?php echo e($sent->links()); ?></div>
    </div>
  </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/messages/index.blade.php ENDPATH**/ ?>