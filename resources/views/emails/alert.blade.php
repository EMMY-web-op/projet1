<!doctype html>
<html lang="fr">
  <body style="font-family:ui-sans-serif,system-ui;line-height:1.5;color:#111827">
    <h2 style="margin:0 0 8px 0">Alerte: {{ $alert->type }}</h2>
    <p style="margin:0 0 12px 0">{{ $alert->message }}</p>
    <p style="margin:0;color:#6b7280">DÃ©clenchÃ©e: {{ optional($alert->triggered_at)->format('Y-m-d H:i') }}</p>
  </body>
</html>
