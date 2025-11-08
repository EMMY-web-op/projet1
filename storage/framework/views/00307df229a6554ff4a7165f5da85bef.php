<!doctype html>
<html lang="<?php echo e(app()->getLocale()); ?>" <?php if(app()->getLocale()==='ar'): ?> dir="rtl" <?php endif; ?> class="h-full <?php if(app()->getLocale()==='ar'): ?> rtl <?php endif; ?>">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Client-side PDF generator (fallback to avoid server installs) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/theme.css')); ?>?v=12">
    <meta name="theme-color" content="#16a34a">
    <!-- Global form borders override (highest precedence) -->
    <style id="form-borders-override">
      .min-h-full input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="hidden"]),
      .min-h-full select,
      .min-h-full textarea {
        border-width: 2px !important;
        border-style: solid !important;
        border-color: #1f2937 !important; /* steel-800 */
        border-radius: .5rem !important;
      }
      .min-h-full input:focus,
      .min-h-full select:focus,
      .min-h-full textarea:focus {
        border-color: #0b7bbb !important;
        box-shadow: 0 0 0 3px rgba(14,165,233,.22) !important;
      }
    </style>
    <style>
      @media print { .no-print { display: none !important; } }
      /* Impression: n'afficher QUE la zone .print-area */
      @media print {
        @page { margin: 16mm; }
        body { margin: 0 !important; background: #ffffff !important; }
        nav, footer { display: none !important; }
        body * { visibility: hidden; }
        .print-area, .print-area * { visibility: visible; }
        .only-print, .only-print * { visibility: visible !important; }
        .print-area { position: absolute; left: 0; top: 0; width: 100%; }
        /* Theme gris/bleu pour impression */
        .print-area h1, .print-area h2, .print-area h3 { color: #1f2937 !important; }
        .print-area table { width: 100%; border-collapse: collapse; }
        .print-area thead th { background: #f3f4f6 !important; color: #1f2937 !important; }
        .print-area th, .print-area td { border: 1px solid #e5e7eb !important; padding: 6px 8px; }
        .only-print { display: block !important; }
        /* Réduire le logo au pictogramme (sans texte) pour éviter le doublon du nom */
        .print-area .print-logo text { display: none !important; }
      }
      .only-print { display: none; }
      /* Fallback inline theme: arrière-plan marron très clair */
      body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'; }
      body.bg-app { background: linear-gradient(180deg, #fefcf9 0%, #fdf8f0 60%, #fefcf9 100%) !important; }
      
         /* SEULEMENT boutons Ajouter/Enregistrer/Modifier en vert */
         button[type="submit"], input[type="submit"], .btn-primary {
           background-color: #16a34a !important;
           color: white !important;
         }
         
         /* Boutons généraux en marron élégant au lieu de bleu */
         .bg-indigo-600, .bg-blue-600 { background-color: #8a582b !important; }
         .bg-indigo-500, .bg-blue-500 { background-color: #a56f3b !important; }
         .hover\:bg-indigo-500:hover, .hover\:bg-blue-500:hover { background-color: #a56f3b !important; }
         .hover\:bg-indigo-600:hover, .hover\:bg-blue-600:hover { background-color: #8a582b !important; }
    </style>
  </head>
  <body class="h-full bg-app">
    <div class="min-h-full">
      <?php if (! (request()->routeIs('login'))): ?>
      <nav class="nav-agri sticky top-0 z-40">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
              <a href="<?php echo e(route('tableau-de-bord')); ?>" class="flex items-center gap-3">
                <?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
              </a>
              <div class="hidden md:flex gap-6 text-sm text-gray-700">
                <?php if(auth()->guard()->check()): ?>
                  <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(url('/produits')); ?>" class="nav-link"><?php echo e(__('app.nav.products')); ?></a>
                    <a href="<?php echo e(url('/fournisseurs')); ?>" class="nav-link"><?php echo e(__('app.nav.suppliers')); ?></a>
                    <a href="<?php echo e(url('/clients')); ?>" class="nav-link">Clients</a>
                    <a href="<?php echo e(url('/lots')); ?>" class="nav-link"><?php echo e(__('app.nav.lots')); ?></a>
                  <?php endif; ?>
                <?php endif; ?>
                <a href="<?php echo e(url('/mouvements')); ?>" class="nav-link"><?php echo e(__('app.nav.movements')); ?></a>
                <a href="<?php echo e(route('stock.overview')); ?>" class="nav-link"><?php echo e(__('app.nav.stock')); ?></a>
                <?php if(auth()->guard()->check()): ?>
                  <?php if(auth()->user()->isAdmin()): ?>
                    <a href="<?php echo e(route('historique.index')); ?>" class="nav-link"><?php echo e(__('app.nav.history')); ?></a>
                    <a href="<?php echo e(route('users.index')); ?>" class="nav-link"><?php echo e(__('app.nav.users')); ?></a>
                  <?php endif; ?>
                  <a href="<?php echo e(route('messages.index')); ?>" class="nav-link relative">Messages
                    <?php $badgeCount = ($navUnreadMessages ?? ($unreadMessagesCount ?? 0)); ?>
                    <?php if($badgeCount > 0): ?>
                      <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs rounded-full px-1"><?php echo e($badgeCount); ?></span>
                    <?php endif; ?>
                  </a>
                <?php endif; ?>
              </div>
            </div>
            <div class="flex items-center gap-3 no-print">
              <?php if(auth()->guard()->check()): ?>
                <a href="/logout" class="text-sm nav-link"><?php echo e(__('app.nav.logout')); ?></a>
              <?php else: ?>
                <?php if (! (request()->routeIs('login'))): ?>
                  <a href="<?php echo e(route('login')); ?>" class="text-sm nav-link"><?php echo e(__('app.nav.login')); ?></a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </nav>
      <?php endif; ?>
      <main class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
          <?php echo $__env->yieldContent('content'); ?>
        </div>
      </main>
      <div class="fixed bottom-6 right-6 no-print">
        <div class="relative">
          <button id="langBtn" class="h-12 w-12 rounded-full bg-gray-800 text-white flex items-center justify-center shadow-lg" title="Langue">
            <span class="text-lg">🌐</span>
          </button>
          
          <div id="langMenu" class="hidden absolute bottom-14 right-0 bg-white border border-gray-200 rounded-md shadow-lg p-2 w-32">
            <form method="POST" action="<?php echo e(route('locale.switch', ['locale'=>'fr'])); ?>" class="block">
              <?php echo csrf_field(); ?>
              <button class="w-full text-left px-2 py-1 hover:bg-gray-50">Français</button>
            </form>
            <form method="POST" action="<?php echo e(route('locale.switch', ['locale'=>'en'])); ?>" class="block">
              <?php echo csrf_field(); ?>
              <button class="w-full text-left px-2 py-1 hover:bg-gray-50">English</button>
            </form>
            <form method="POST" action="<?php echo e(route('locale.switch', ['locale'=>'ar'])); ?>" class="block">
              <?php echo csrf_field(); ?>
              <button class="w-full text-left px-2 py-1 hover:bg-gray-50">العربية</button>
            </form>
          </div>
        </div>
      </div>
      <div class="fixed bottom-6 left-6 no-print">
        <div class="relative">
          <button id="contactBtn" class="h-12 w-12 rounded-full bg-gray-800 text-white flex items-center justify-center shadow-lg" title="Contact">
            <span class="text-lg">☎️</span>
          </button>
          <div id="contactMenu" class="hidden absolute bottom-14 left-0 bg-white border border-gray-200 rounded-md shadow-lg p-3 w-56 text-sm text-gray-700">
            <div class="font-semibold mb-1">Contact</div>
            <div>✉️ <a class="link-primary hover:underline" href="mailto:imanefaith120@gmail.com">imanefaith120@gmail.com</a></div>
          </div>
        </div>
      </div>
      <script>
        let deferredPrompt = null;
        document.addEventListener('DOMContentLoaded', function(){
          const btn = document.getElementById('langBtn');
          const menu = document.getElementById('langMenu');
          if(btn && menu){
            btn.addEventListener('click', function(){
              menu.classList.toggle('hidden');
            });
            document.addEventListener('click', function(e){
              if(!btn.contains(e.target) && !menu.contains(e.target)){
                menu.classList.add('hidden');
              }
            });
          }
          const cbtn = document.getElementById('contactBtn');
          const cmenu = document.getElementById('contactMenu');
          if(cbtn && cmenu){
            cbtn.addEventListener('click', function(){
              cmenu.classList.toggle('hidden');
            });
            document.addEventListener('click', function(e){
              if(!cbtn.contains(e.target) && !cmenu.contains(e.target)){
                cmenu.classList.add('hidden');
              }
            });
          }
          // Désactive tout service worker déjà enregistré (évite /sw.js/...)
          if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(regs){
              regs.forEach(function(r){ r.unregister(); });
            });
          }
        });
        // Client PDF export: build a clean header (date left, logo right) + table
        window.downloadPdf = function(filename){
          try {
            var area = document.querySelector('.print-area');
            if(!area){ alert('Zone à imprimer introuvable'); return; }
            var wrapper = document.createElement('div');
            // Header
            var header = document.createElement('div');
            header.style.display='flex'; header.style.alignItems='center'; header.style.justifyContent='space-between';
            header.style.padding='10px 12px'; header.style.borderBottom='1px solid #e5e7eb';
            var dateEl = document.createElement('div');
            var now = new Date();//
            var pad = n=> (n<10?'0'+n:n);
            dateEl.textContent = now.getFullYear()+'-'+pad(now.getMonth()+1)+'-'+pad(now.getDate())+' '+pad(now.getHours())+':'+pad(now.getMinutes());
            dateEl.style.fontSize='12px'; dateEl.style.color='#6b7280';
            var logoEl = document.createElement('div');
            logoEl.style.height='40px'; logoEl.style.lineHeight='0';
            logoEl.innerHTML = `<?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>`;
            header.appendChild(dateEl); header.appendChild(logoEl);//
            // Supprimer tout en-tête déjà présent dans la zone à imprimer
            var existing = area.querySelector('.pdf-header');
            if (existing) { existing.parentNode.removeChild(existing); }
            // Content (table only, simplified styles for PDF)
            var content = document.createElement('div');
            content.innerHTML = area.innerHTML;
            // Clean Tailwind classes and enforce print-friendly CSS
            var style = document.createElement('style');
            style.textContent = `
              *{box-sizing:border-box}
              h1,h2,h3{margin:0 0 8px;color:#1f2937}
              table{width:100%;border-collapse:collapse;font-size:10px;line-height:1.3}
              thead{display:table-header-group}
              thead th{background:#f3f4f6;color:#1f2937}
              th,td{border:1px solid #e5e7eb;padding:6px 8px;vertical-align:top}
              tr{page-break-inside:avoid}
            `;
            wrapper.appendChild(style);
            // Assemble
            wrapper.appendChild(header); wrapper.appendChild(content);
            if (window.html2pdf) {
              var opt = {
                margin:       [10,10,12,10],
                filename:     (filename && typeof filename==='string' ? filename : 'historique.pdf'),
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, logging: false, scrollY: 0 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'landscape' }
              };
              html2pdf().set(opt).from(wrapper).save();
            } else {
              // Fallback: ouvrir une fenêtre propre et lancer impression (utilisateur enregistre en PDF)
              var w = window.open('', '_blank');
              w.document.write('<html><head><title>Historique</title>');
              w.document.write('<style>body{font-family:Inter,Arial,sans-serif;margin:12mm;} h1{margin:0 0 8px;color:#1f2937} table{width:100%;border-collapse:collapse;font-size:10px;line-height:1.3} th,td{border:1px solid #e5e7eb;padding:6px 8px} thead{display:table-header-group} thead th{background:#f3f4f6;color:#1f2937} tr{page-break-inside:avoid} .head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;border-bottom:1px solid #e5e7eb;padding-bottom:6px}</style>');
              w.document.write('</head><body>');
              w.document.write('<div class="head"><div style="font-size:12px;color:#6b7280">'+dateEl.textContent+'</div><div style="height:40px;line-height:0">'+logoEl.innerHTML+'</div></div>');
              w.document.body.appendChild(content);
              w.document.write('</body></html>');
              w.document.close();
              w.focus();
              setTimeout(function(){ w.print(); }, 300);
            }
          } catch(e){ console.error(e); alert('Export PDF indisponible.'); }
        };
        // Eviter que le titre "TrackOne" s'imprime dans l'en-tête du navigateur
        (function(){
          var originalTitle = document.title;
          function beforePrint(){ document.title = ' '; }
          function afterPrint(){ document.title = originalTitle; }
          if (window.matchMedia) {
            var mediaQueryList = window.matchMedia('print');
            mediaQueryList.addListener(function(mql){ mql.matches ? beforePrint() : afterPrint(); });
          }
          window.addEventListener('beforeprint', beforePrint);
          window.addEventListener('afterprint', afterPrint);
        })();
        
      </script>
    </div>
  </body>
</html>
<?php /**PATH C:\Users\Windows\Gestion\resources\views/layouts/app.blade.php ENDPATH**/ ?>