<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — BudgetWise</title>
  <meta name="description" content="Connectez-vous à votre espace BudgetWise">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="url(#g1)" stroke-width="2">
        <defs><linearGradient id="g1" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#6C63FF"/><stop offset="100%" stop-color="#3FC6F1"/></linearGradient></defs>
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <span>BudgetWise</span>
    </div>
    <h1 class="auth-title">Bienvenue !</h1>
    <p class="auth-sub">Connectez-vous à votre espace financier</p>

    <?php if ($err = Session::flash('error')): ?>
      <div class="alert alert-error" style="margin-bottom:1rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?= e($err) ?>
      </div>
    <?php endif; ?>
    <?php if ($errors = Session::flash('errors')): ?>
      <div class="alert alert-error" style="margin-bottom:1rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>
    <?php if ($success = Session::flash('success')): ?>
      <div class="alert alert-success" style="margin-bottom:1rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <?= e($success) ?>
      </div>
    <?php endif; ?>

    <?php $old = Session::flash('old') ?? []; ?>
    <form method="POST" action="<?= BASE_URL ?>/login" novalidate>
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label" for="email">Adresse email</label>
        <input id="email" type="email" name="email" class="form-control"
               placeholder="vous@exemple.com" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Mot de passe</label>
        <div style="position:relative">
          <input id="password" type="password" name="password" class="form-control"
                 placeholder="••••••••" required autocomplete="current-password">
          <button type="button" onclick="togglePwd('password')"
                  style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--text-s);cursor:pointer;padding:0">
            <svg id="eye-password" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block" style="margin-top:.5rem;padding:.8rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
        </svg>
        Se connecter
      </button>
    </form>
    <p class="auth-link">Pas encore de compte ? <a href="<?= BASE_URL ?>/register">Créer un compte</a></p>

    <div style="margin-top:1.5rem;padding:1rem;background:var(--surface2);border-radius:var(--radius-s);font-size:.78rem;color:var(--text-s);text-align:center;border:1px solid var(--border)">
      <strong style="color:var(--text-m)">Compte admin par défaut</strong><br>
      admin@budget.app / Admin@1234
    </div>
  </div>
</div>
<script>
function togglePwd(id){
  const el=document.getElementById(id);
  el.type=el.type==='password'?'text':'password';
}
</script>
</body>
</html>
