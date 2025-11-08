
<?php $__env->startSection('content'); ?>
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold text-gray-900">Clients</h1>
    <a href="<?php echo e(url('clients/create')); ?>" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Ajouter</a>
  </div>

  <?php if(session('success')): ?>
    <div class="mb-4 rounded-md bg-green-50 text-green-800 border border-green-200 px-4 py-2 text-sm">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>

  <form method="get" class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
    <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Rechercher..." class="rounded-md border-gray-300">
    <button class="rounded-md bg-gray-800 text-white px-4 py-2">Filtrer</button>
  </form>

  <div class="bg-white shadow-sm ring-1 ring-gray-200 rounded-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
          <th class="px-4 py-3"></th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y divide-gray-200">
        <?php if(isset($clients)): ?>
          <?php $__empty_1 = true; $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
          <tr>
            <td class="px-4 py-3"><?php echo e($c->name); ?></td>
            <td class="px-4 py-3"><?php echo e($c->contact_name ?? '—'); ?></td>
            <td class="px-4 py-3"><?php echo e($c->phone ?? '—'); ?></td>
            <td class="px-4 py-3"><?php echo e($c->email ?? '—'); ?></td>
            <td class="px-4 py-3 text-right">
              <form method="POST" action="<?php echo e(route('clients.delete', ['client' => $c->getRouteKey()])); ?>" onsubmit="return confirm('Supprimer ce client ?')" class="inline">
                <?php echo csrf_field(); ?>
                <button class="text-red-600 hover:text-red-800">Supprimer</button>
              </form>
            </td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun client</td></tr>
          <?php endif; ?>
        <?php else: ?>
          <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucun client</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-4">
    <?php if(isset($clients)): ?>
      <?php echo e($clients->links()); ?>

    <?php endif; ?>
  </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/clients/index.blade.php ENDPATH**/ ?>