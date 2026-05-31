<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>404 — Page introuvable | BudgetWise</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;padding:2rem;background:var(--bg)">
  <div style="font-size:7rem;font-weight:800;line-height:1;background:linear-gradient(135deg,var(--primary),var(--info));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:1rem">404</div>
  <h1 style="font-size:1.5rem;font-weight:700;margin-bottom:.5rem">Page introuvable</h1>
  <p style="color:var(--text-s);margin-bottom:2rem">La page que vous cherchez n'existe pas ou a été déplacée.</p>
  <a href="<?= BASE_URL ?>/dashboard" style="display:inline-flex;align-items:center;gap:.5rem;padding:.75rem 1.5rem;background:linear-gradient(135deg,var(--primary),var(--primary-l));color:#fff;border-radius:var(--radius-s);font-weight:600;text-decoration:none">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Retour au tableau de bord
  </a>
</div>
</body>
</html>
