<?php $__env->startSection('content'); ?>
  <div class="min-h-[80vh] grid grid-cols-1 lg:grid-cols-2 gap-0 rounded-2xl overflow-hidden shadow-sm">
    <!-- Left hero: agri gradient + larger logo -->
    <div class="relative hidden lg:block login-hero">
      <div class="absolute inset-0 hero"></div>
      <div class="relative h-full flex flex-col items-center justify-center p-8 text-center">
        <div class="leading-none mb-3" style="transform:scale(2.1)"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <h2 class="text-4xl font-extrabold text-gray-900 leading-none">Bienvenue</h2>
        <p class="mt-2 text-gray-700 max-w-sm">Connectez-vous pour continuer</p>
      </div>
    </div>
    <!-- Right form card -->
    <div class="p-6 lg:p-10 flex items-center">
      <div class="mx-auto w-full max-w-md">
        <div class="text-center mb-6 lg:hidden">
          <div class="mx-auto mb-2 leading-none" style="height:150px;line-height:0"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
          <h2 class="text-3xl font-extrabold text-gray-900 leading-none">Bienvenue</h2>
          <p class="text-gray-700">Connectez-vous pour continuer</p>
        </div>
        <div class="bg-white/90 backdrop-blur-sm ring-1 ring-gray-200 rounded-2xl shadow-md p-6">
        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-5">
          <?php echo csrf_field(); ?>
          <div>
            <label class="block text-sm font-medium text-gray-900 mb-1">Email</label>
            <div class="relative">
              <input name="email" type="email" autocomplete="email" class="w-full border rounded-xl pl-10 pr-3 py-2 bg-white" placeholder="ex: vous@trackone.com" required />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2.94 6.34L10 10.88l7.06-4.54A2 2 0 0015.94 5H4.06a2 2 0 00-1.12 1.34z"/><path d="M18 8.12l-8 5.14-8-5.14V14a2 2 0 002 2h12a2 2 0 002-2V8.12z"/></svg>
              </span>
            </div>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-600 text-sm mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-900 mb-1">Mot de passe</label>
            <div class="relative">
              <input name="password" type="password" autocomplete="current-password" class="w-full border rounded-xl pl-10 pr-3 py-2 bg-white" placeholder="••••••••" required />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5 8a5 5 0 1110 0v2h1a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6a1 1 0 011-1h1V8zm2 0a3 3 0 116 0v2H7V8z" clip-rule="evenodd"/></svg>
              </span>
            </div>
          </div>
          <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-gray-900">
              <input type="checkbox" name="remember" class="rounded border" /> Se souvenir de moi
            </label>
          </div>
          <button class="btn-primary w-full py-2 rounded-xl">Se connecter</button>
        </form>
        </div>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>








<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/auth/login.blade.php ENDPATH**/ ?>