<?php
session_start();
require_once __DIR__ . '/../../controller/config.php';
if (!isset($_SESSION['uid'])) {
    header('Location: ' . BASE_URL . 'view/FrontOffice/login.php');
    exit;
}

// Exemple de données (à remplacer par ton vrai controller plus tard)
$paymentMethods = $paymentMethods ?? [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abonnement & Don - PerfRan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-start: #026875;
            --sidebar-end: #074149;
            --accent:#8b5cf6;
            --green:#10b981;
            --muted:#94a3b8;
            --border:#334155;
            --text:#e2e8f0;
            --card:#1e293b;
        }
        [data-theme="light"] {
            --text:#0f172a;
            --card:#ffffff;
            --muted:#6b7280;
            --border:#e2e8f0;
        }

        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Inter',sans-serif;background:var(--card);color:var(--text);display:flex;min-height:100vh;}
        .sidebar{width:280px;padding:30px 24px;border-right:1px solid var(--border);background:linear-gradient(180deg,var(--sidebar-start),var(--sidebar-end));}
        .profile-img{width:72px;height:72px;border-radius:50%;background:#ec4899;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:28px;color:white;font-weight:bold;}
        .username,.email{text-align:center;color:var(--text);}
        nav a{display:flex;align-items:center;gap:12px;padding:11px 16px;color:var(--text);border-radius:8px;margin-bottom:6px;font-size:14px;text-decoration:none;}
        nav a:hover,nav a.active{background:rgba(255,255,255,0.06);}
        .logout{color:#fce7e9;margin-top:50px;}
        .theme-toggle{display:block;margin:18px auto;padding:10px;border-radius:8px;border:none;background:rgba(255,255,255,0.08);color:var(--text);cursor:pointer;font-weight:600;}
        .main{flex:1;padding:40px;}
        .card{background:var(--card);border-radius:16px;padding:32px;border:1px solid var(--border);max-width:800px;margin:0 auto;}
        h2{font-size:28px;margin-bottom:24px;color:var(--text);}
        .method{background:rgba(30,41,59,.7);padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid var(--border);color:var(--text);}
        label{display:block;margin:8px 0 6px;color:var(--muted);font-size:14px;}
        input,select{padding:12px;border-radius:8px;border:1px solid var(--border);background:#334155;color:white;width:100%;margin-bottom:16px;}
        [data-theme="light"] input, [data-theme="light"] select { background:#f3f4f6; color:var(--text); border:1px solid var(--border); }
        button{background:var(--accent);color:white;padding:12px 24px;border:none;border-radius:8px;font-weight:600;cursor:pointer;}
        button:hover{background:#7c3aed;}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="profile-img">PR</div>
    <div class="username"><?= htmlspecialchars($_SESSION['uid']) ?></div>
    <div class="email"><?= htmlspecialchars($_SESSION['email'] ?? '') ?></div>

    <button id="themeToggle" class="theme-toggle" aria-pressed="false">Toggle theme</button>

   <nav>
    <!-- THIS IS THE ONE THAT WILL ALWAYS BE VISIBLE AND ACTIVE ON DASHBOARD -->
    <a href="<?= BASE_URL ?>view/FrontOffice/dashboard.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : '' ?>">
        Tableau de bord
    </a>
    
    <a href="<?= BASE_URL ?>view/FrontOffice/account-profile.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'account-profile.php') ? 'active' : '' ?>">
        Mon Profil
    </a>
    
    <a href="<?= BASE_URL ?>view/FrontOffice/account-payment-details.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'account-payment-details.php') ? 'active' : '' ?>">
        Abonnement / Don
    </a>
    
    <a href="<?= BASE_URL ?>view/FrontOffice/account-settings.php" class="<?= (basename($_SERVER['PHP_SELF']) == 'account-settings.php') ? 'active' : '' ?>">
        Paramètres
    </a>
    
    <a href="<?= BASE_URL ?>view/FrontOffice/account-delete.php" style="color:#fff;">
        Supprimer le compte
    </a>
    
    <a href="<?= BASE_URL ?>controller/auth.php?action=logout" class="logout">
        Déconnexion
    </a>
</nav>
</aside>

<main class="main">
    <div class="card">
        <h2>Abonnement & Don</h2>

        <?php if (empty($paymentMethods)): ?>
            <p style="color:var(--muted);">Aucun moyen de paiement enregistré pour le moment.</p>
        <?php else: ?>
            <?php foreach ($paymentMethods as $p): ?>
                <div class="method">
                    <?= htmlspecialchars($p['type'] ?? 'Carte') ?> •••• <?= htmlspecialchars($p['last4'] ?? '0000') ?>
                    (Expire <?= htmlspecialchars($p['expiry_month'] ?? '') ?>/<?= htmlspecialchars($p['expiry_year'] ?? '') ?>)
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <h3 style="margin-top:32px;">Faire un don ou prendre un abonnement Premium</h3>
        <form method="post" action="<?= BASE_URL ?>controller/add-payment.php">
            <label>Type</label>
            <select name="type">
                <option value="card">Carte bancaire</option>
                <option value="paypal">PayPal</option>
            </select>
            <label>Derniers 4 chiffres (ex: 4242)</label>
            <input type="text" name="last4" placeholder="4242" maxlength="4">
            <label>Mois d'expiration</label>
            <input type="text" name="expiry_month" placeholder="MM" maxlength="2">
            <label>Année d'expiration</label>
            <input type="text" name="expiry_year" placeholder="YYYY" maxlength="4">
            <button type="submit">Enregistrer le moyen de paiement</button>
        </form>
    </div>
</main>

<script>
(function(){
    const saved = localStorage.getItem('pref-theme') || 'dark';
    const html = document.documentElement;
    function setTheme(t){
        html.setAttribute('data-theme', t);
        const btn = document.getElementById('themeToggle');
        if(btn){
            btn.textContent = t === 'dark' ? '🌞 Light' : '🌙 Dark';
            btn.setAttribute('aria-pressed', String(t==='light'));
        }
    }
    setTheme(saved);
    document.addEventListener('DOMContentLoaded', function(){
        const btn = document.getElementById('themeToggle');
        if(!btn) return;
        btn.addEventListener('click', function(){
            const current = html.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
            setTheme(current);
            localStorage.setItem('pref-theme', current);
        });
    });
})();
</script>
</body>
</html>