<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Inscription — Stouchi</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <!-- Anti-flash: apply light background before first paint -->
  <script>if(localStorage.getItem('bw-theme')==='light'){document.documentElement.classList.add('lm-pre')}</script>
  <style>.lm-pre body{background:#F0F2FA!important}</style>
</head>
<body>
<script>if(localStorage.getItem('bw-theme')==='light')document.body.classList.add('light-mode');</script>
<button onclick="toggleTheme()" aria-label="Changer le thème" title="Mode clair / sombre"
  style="position:fixed;top:1.25rem;right:1.25rem;z-index:999;width:38px;height:38px;border-radius:8px;
         background:var(--surface);border:1px solid var(--border);cursor:pointer;color:var(--text-m);
         display:flex;align-items:center;justify-content:center;transition:all .2s">
  <svg id="auth-theme-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px">
    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
  </svg>
</button>
<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="url(#g2)" stroke-width="2">
        <defs><linearGradient id="g2" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#6C63FF"/><stop offset="100%" stop-color="#3FC6F1"/></linearGradient></defs>
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
      <span>Stouchi</span>
    </div>
    <h1 class="auth-title">Créer un compte</h1>
    <p class="auth-sub">Rejoignez Stouchi et maîtrisez vos finances</p>

    <?php if ($errors = Session::flash('errors')): ?>
      <div class="alert alert-error" style="margin-bottom:1rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;flex-shrink:0"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <ul><?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <?php $old = Session::flash('old') ?? []; ?>
    <form method="POST" action="<?= BASE_URL ?>/register" novalidate>
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label" for="name">Nom complet</label>
        <input id="name" type="text" name="name" class="form-control"
               placeholder="Jean Dupont" value="<?= e($old['name'] ?? '') ?>" required autocomplete="name">
      </div>
      <div class="form-group">
        <label class="form-label" for="reg-email">Adresse email</label>
        <input id="reg-email" type="email" name="email" class="form-control"
               placeholder="vous@exemple.com" value="<?= e($old['email'] ?? '') ?>" required autocomplete="email">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="reg-pwd">Mot de passe</label>
          <input id="reg-pwd" type="password" name="password" class="form-control"
                 placeholder="Min. 8 caractères" required autocomplete="new-password">
        </div>
        <div class="form-group">
          <label class="form-label" for="reg-confirm">Confirmer</label>
          <input id="reg-confirm" type="password" name="password_confirmation" class="form-control"
                 placeholder="Répétez" required autocomplete="new-password">
        </div>
      </div>
      <!-- Password strength bar -->
      <div style="margin-top:-.5rem;margin-bottom:1rem">
        <div class="progress-wrap" style="height:4px">
          <div class="progress-bar" id="pwdStrengthBar" style="width:0;background:var(--danger);transition:width .3s,background .3s"></div>
        </div>
        <div id="pwdStrengthLabel" style="font-size:.72rem;color:var(--text-s);margin-top:.3rem"></div>
      </div>
      <button type="submit" class="btn btn-primary btn-block" style="padding:.8rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
        Créer mon compte
      </button>
    </form>
    <p class="auth-link">Déjà un compte ? <a href="<?= BASE_URL ?>/login">Se connecter</a></p>
  </div>
</div>
<script>
/* Password strength meter */
const pwdInput = document.getElementById('reg-pwd');
const bar = document.getElementById('pwdStrengthBar');
const lbl = document.getElementById('pwdStrengthLabel');
if (pwdInput) {
  pwdInput.addEventListener('input', () => {
    const v = pwdInput.value;
    let s = 0;
    if (v.length >= 8) s++; if (v.length >= 12) s++;
    if (/[A-Z]/.test(v)) s++; if (/[0-9]/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
    const pct = Math.min(100, s * 20);
    const colors = ['#FF6B6B','#FFB347','#FFE08A','#00D4AA','#00ffc8'];
    const labels = ['Très faible','Faible','Moyen','Fort','Très fort'];
    bar.style.width = pct + '%';
    bar.style.background = colors[s-1] || '#FF6B6B';
    lbl.textContent = v ? (labels[s-1] || 'Très faible') : '';
  });
}
</script>
<script src="<?= BASE_URL ?>/public/js/app.js"></script>
</body>
</html>
