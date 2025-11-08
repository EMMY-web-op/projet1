<?php $__env->startSection('content'); ?>
  <div class="mb-4">
    <a href="<?php echo e(route('messages.index')); ?>" class="text-indigo-600 hover:underline">← Retour</a>
  </div>
  <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
    <div class="text-sm text-gray-600 mb-2">De: <?php echo e(optional($message->sender)->name); ?> → À: <?php echo e(optional($message->recipient)->name); ?></div>
    <h1 class="text-xl font-semibold mb-4"><?php echo e($message->subject ?: '(Sans objet)'); ?></h1>
    <div class="prose max-w-none whitespace-pre-line"><?php echo e($message->body); ?></div>
    <div class="mt-4 text-xs text-gray-500">Envoyé le <?php echo e(optional($message->created_at)->format('Y-m-d H:i')); ?></div>
    <div class="mt-6 flex gap-3">
      <form method="POST" action="<?php echo e(route('messages.destroy', $message)); ?>" onsubmit="return confirm('Supprimer ce message ?')">
        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button class="text-red-600 hover:underline">Supprimer</button>
      </form>
      <a href="<?php echo e(route('messages.index')); ?>" class="text-indigo-600 hover:underline">Retour</a>
    </div>
  </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/messages/show.blade.php ENDPATH**/ ?>