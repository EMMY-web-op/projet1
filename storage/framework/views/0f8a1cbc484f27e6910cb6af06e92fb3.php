
<?php $__env->startSection('content'); ?>
  <!-- Elegant Hero Section -->
  <div class="mb-8 hero rounded-3xl p-8 ring-1 ring-wood-200 shadow-lg">
    <div class="flex items-center gap-6">
      <div class="h-16 w-16 rounded-2xl flex items-center justify-center bg-gradient-to-br from-agri-100 to-agri-200 shadow-md">
        <?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
      <div class="flex-1">
        <h1 class="text-3xl font-bold text-wood-900 mb-2"><?php echo e(__('app.dashboard.title')); ?></h1>
        <p class="text-lg text-wood-700"><?php echo e(__('app.dashboard.welcome')); ?></p>
      </div>
      <div class="hidden lg:block">
        <svg width="200" height="100" viewBox="0 0 250 120" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0,90 C50,50 80,70 125,40 C170,10 200,50 250,20" stroke="rgba(34,197,94,.4)" stroke-width="4" fill="none"/>
          <circle cx="45" cy="75" r="4" fill="rgba(34,197,94,.5)"/>
          <circle cx="125" cy="45" r="4" fill="rgba(34,197,94,.5)"/>
          <circle cx="205" cy="25" r="4" fill="rgba(34,197,94,.5)"/>
        </svg>
      </div>
    </div>
  </div>

  <!-- Elegant Stats Grid -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="p-6 rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg hover:shadow-xl transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm font-semibold text-wood-600 uppercase tracking-wide"><?php echo e(__('app.dashboard.products')); ?></div>
          <div class="mt-2 text-4xl font-bold text-wood-900"><?php echo e(\App\Models\Models\Product::count()); ?></div>
          <div class="text-xs text-wood-500 mt-1">Produits enregistrés</div>
        </div>
        <div class="h-14 w-14 rounded-xl flex items-center justify-center text-white shadow-lg" style="background: linear-gradient(135deg, var(--agri-500), var(--agri-600))">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
        </div>
      </div>
    </div>
    
    <div class="p-6 rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg hover:shadow-xl transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm font-semibold text-wood-600 uppercase tracking-wide"><?php echo e(__('app.dashboard.lots')); ?></div>
          <div class="mt-2 text-4xl font-bold text-wood-900"><?php echo e(\App\Models\Models\Lot::count()); ?></div>
          <div class="text-xs text-wood-500 mt-1">Lots actifs</div>
        </div>
        <div class="h-14 w-14 rounded-xl flex items-center justify-center text-white shadow-lg" style="background: linear-gradient(135deg, var(--wood-500), var(--wood-600))">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16v12H4z"/></svg>
        </div>
      </div>
    </div>
    
    <div class="p-6 rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg hover:shadow-xl transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm font-semibold text-wood-600 uppercase tracking-wide"><?php echo e(__('app.dashboard.alerts_active')); ?></div>
          <div class="mt-2 text-4xl font-bold text-red-600"><?php echo e(\App\Models\Models\Alert::where('is_active', true)->count()); ?></div>
          <div class="text-xs text-wood-500 mt-1">Alertes actives</div>
        </div>
        <div class="h-14 w-14 rounded-xl flex items-center justify-center text-white shadow-lg bg-gradient-to-br from-red-500 to-red-600">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M5.07 19h13.86L12 3 5.07 19z"/></svg>
        </div>
      </div>
    </div>
    
    <div class="p-6 rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg hover:shadow-xl transition-all duration-300">
      <div class="flex items-center justify-between">
        <div>
          <div class="text-sm font-semibold text-wood-600 uppercase tracking-wide"><?php echo e(__('app.dashboard.moves_30d')); ?></div>
          <div class="mt-2 text-4xl font-bold text-wood-900"><?php echo e(\App\Models\Models\StockMovement::where('created_at', '>=', now()->subDays(30))->count()); ?></div>
          <div class="text-xs text-wood-500 mt-1">Mouvements (30j)</div>
        </div>
        <div class="h-14 w-14 rounded-xl flex items-center justify-center text-white shadow-lg" style="background: linear-gradient(135deg, var(--agri-600), var(--agri-700))">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12h18M12 3v18"/></svg>
        </div>
      </div>
    </div>
  </div>

  <!-- Elegant Alerts Section -->
  <div class="mb-8 rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-wood-200 bg-gradient-to-r from-wood-50 to-cream-50">
      <div class="flex items-center gap-3">
        <div class="h-8 w-8 rounded-lg flex items-center justify-center bg-red-100">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M5.07 19h13.86L12 3 5.07 19z"/></svg>
        </div>
        <h2 class="text-lg font-bold text-wood-900"><?php echo e(__('app.dashboard.alerts')); ?></h2>
      </div>
    </div>
    <div class="p-6">
      <?php $alerts = \App\Models\Models\Alert::where('is_active', true)->latest('triggered_at')->take(10)->get(); ?>
      <?php if($alerts->isEmpty()): ?>
        <div class="text-center py-8">
          <div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
          </div>
          <p class="text-wood-600 font-medium"><?php echo e(__('app.dashboard.no_alert')); ?></p>
        </div>
      <?php else: ?>
        <div class="space-y-3">
          <?php $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 hover:bg-red-100 transition-colors">
              <div class="flex items-start gap-3">
                <div class="h-6 w-6 rounded-full bg-red-200 flex items-center justify-center flex-shrink-0 mt-0.5">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1">
                  <div class="text-sm font-medium text-red-900"><?php echo e($a->message); ?></div>
                  <div class="text-xs text-red-600 mt-1"><?php echo e($a->type); ?> • <?php echo e(optional($a->triggered_at)->diffForHumans()); ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Elegant Bottom Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-wood-200 bg-gradient-to-r from-wood-50 to-cream-50">
        <div class="flex items-center gap-3">
          <div class="h-8 w-8 rounded-lg flex items-center justify-center bg-red-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M5.07 19h13.86L12 3 5.07 19z"/></svg>
          </div>
          <h2 class="text-lg font-bold text-wood-900"><?php echo e(__('app.dashboard.critical')); ?></h2>
        </div>
      </div>
      <div class="p-6">
        <?php
          $criticalProductIds = \App\Models\Models\Alert::where('is_active', true)->where('type','low_stock')->pluck('product_id');
          $criticalProducts = \App\Models\Models\Product::whereIn('id', $criticalProductIds)->with('threshold')->get();
        ?>
        <?php if($criticalProducts->isEmpty()): ?>
          <div class="text-center py-8">
            <div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-wood-600 font-medium"><?php echo e(__('app.dashboard.no_critical')); ?></p>
          </div>
        <?php else: ?>
          <div class="space-y-3">
            <?php $__currentLoopData = $criticalProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="p-4 rounded-xl bg-red-50 border border-red-200 hover:bg-red-100 transition-colors">
                <div class="flex items-center justify-between">
                  <div class="text-sm font-medium text-red-900"><?php echo e($p->name); ?></div>
                  <div class="text-xs text-red-600 bg-red-200 px-2 py-1 rounded-full">Seuil: <?php echo e(optional($p->threshold)->minimum_quantity); ?> <?php echo e(optional($p->threshold)->unit); ?></div>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    
    <div class="rounded-2xl bg-white ring-1 ring-wood-200 shadow-lg overflow-hidden">
      <div class="px-6 py-4 border-b border-wood-200 bg-gradient-to-r from-wood-50 to-cream-50">
        <div class="flex items-center gap-3">
          <div class="h-8 w-8 rounded-lg flex items-center justify-center bg-amber-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          </div>
          <h2 class="text-lg font-bold text-wood-900"><?php echo e(__('app.dashboard.expiry_30d')); ?></h2>
        </div>
      </div>
      <div class="p-6">
        <?php
          $now = now();
          $limit = now()->addDays(30);
          $soonLots = \App\Models\Models\Lot::with(['product'])
            ->whereNotNull('expiration_date')
            ->whereDate('expiration_date','>=',$now->toDateString())
            ->whereDate('expiration_date','<=',$limit->toDateString())
            ->orderBy('expiration_date')
            ->take(10)
            ->get();
        ?>
        <?php if($soonLots->isEmpty()): ?>
          <div class="text-center py-8">
            <div class="h-16 w-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <p class="text-wood-600 font-medium"><?php echo e(__('app.dashboard.no_expiry')); ?></p>
          </div>
        <?php else: ?>
          <div class="space-y-3">
            <?php $__currentLoopData = $soonLots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 hover:bg-amber-100 transition-colors">
                <div class="flex items-center justify-between">
                  <span class="text-sm font-medium text-amber-900"><?php echo e(optional($lot->product)->name); ?> • Lot <?php echo e($lot->lot_number); ?></span>
                  <span class="text-xs text-amber-700 bg-amber-200 px-2 py-1 rounded-full font-medium"><?php echo e(optional($lot->expiration_date)->format('Y-m-d')); ?></span>
                </div>
              </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  
  <script>
    // Auto-refresh dashboard every 30 seconds to keep stats up to date
    setInterval(function(){
      if (document.visibilityState === 'visible') {
        window.location.reload();
      }
    }, 30000);
  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Windows\Gestion\resources\views/dashboard.blade.php ENDPATH**/ ?>