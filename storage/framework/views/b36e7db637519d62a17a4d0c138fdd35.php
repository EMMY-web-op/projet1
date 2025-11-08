<?php /* Artistic GreenLedger Logo */ ?>
<svg width="200" height="50" viewBox="0 0 300 60" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="GreenLedger" style="display:block">
  <defs>
    <linearGradient id="leafGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#22C55E"/>
      <stop offset="50%" stop-color="#16A34A"/>
      <stop offset="100%" stop-color="#14532D"/>
    </linearGradient>
    <linearGradient id="woodGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#D8B99A"/>
      <stop offset="50%" stop-color="#A56F3B"/>
      <stop offset="100%" stop-color="#6B4523"/>
    </linearGradient>
    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#F3E8DC"/>
      <stop offset="100%" stop-color="#C2926A"/>
    </linearGradient>
    <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
      <feDropShadow dx="1" dy="2" stdDeviation="1" flood-color="#000000" flood-opacity="0.1"/>
    </filter>
  </defs>
  
  <!-- Artistic emblem: Tree with ledger elements -->
  <g transform="translate(10,8)">
    <!-- Background circle -->
    <circle cx="20" cy="20" r="20" fill="url(#goldGrad)" filter="url(#shadow)"/>
    
    <!-- Tree trunk -->
    <rect x="18" y="25" width="4" height="8" fill="url(#woodGrad)" rx="1"/>
    
    <!-- Tree leaves -->
    <ellipse cx="20" cy="20" rx="8" ry="6" fill="url(#leafGrad)"/>
    <ellipse cx="20" cy="18" rx="6" ry="4" fill="url(#leafGrad)" opacity="0.8"/>
    
    <!-- Ledger lines (subtle) -->
    <line x1="12" y1="32" x2="28" y2="32" stroke="url(#woodGrad)" stroke-width="0.5" opacity="0.6"/>
    <line x1="12" y1="34" x2="28" y2="34" stroke="url(#woodGrad)" stroke-width="0.5" opacity="0.4"/>
    <line x1="12" y1="36" x2="28" y2="36" stroke="url(#woodGrad)" stroke-width="0.5" opacity="0.3"/>
  </g>
  
  <!-- Elegant wordmark -->
  <g transform="translate(70,20)">
    <!-- "Green" in wood color with elegant styling -->
    <text x="0" y="20" font-family="'Playfair Display', 'Georgia', serif" font-weight="700" font-size="24" fill="url(#woodGrad)" letter-spacing="1px">Green</text>
    
    <!-- "Ledger" in green with elegant styling -->
    <text x="85" y="20" font-family="'Playfair Display', 'Georgia', serif" font-weight="700" font-size="24" fill="url(#leafGrad)" letter-spacing="1px">Ledger</text>
    
    <!-- Elegant underline -->
    <path d="M0 28 Q42 32 85 28 Q127 32 170 28" stroke="url(#woodGrad)" stroke-width="1.5" fill="none" opacity="0.7"/>
    
    <!-- Decorative elements -->
    <circle cx="5" cy="28" r="1" fill="url(#leafGrad)" opacity="0.8"/>
    <circle cx="175" cy="28" r="1" fill="url(#woodGrad)" opacity="0.8"/>
  </g>
</svg>






<?php /**PATH C:\Users\Windows\Gestion\resources\views/partials/logo.blade.php ENDPATH**/ ?>