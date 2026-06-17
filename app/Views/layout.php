<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($title) ? $title : 'Gestion Caisse'; ?> · Supermarché</title>
    <style>
        :root{
            --bg:#F6F7FB; --surface:#FFFFFF; --ink:#16171F; --muted:#6B6F80;
            --border:#E6E8F0; --primary:#4F46E5; --primary-dark:#4338CA; --danger:#DC2626;
            --radius:14px; --shadow:0 1px 2px rgba(16,17,31,.04),0 8px 24px rgba(16,17,31,.06);
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);color:var(--ink);line-height:1.55;
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;}
        a{color:var(--primary);text-decoration:none}
        a:hover{text-decoration:underline}

        .site-header{background:var(--surface);border-bottom:1px solid var(--border)}
        .nav{max-width:920px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;gap:18px}
        .brand{display:flex;align-items:center;gap:10px;font-weight:700;color:var(--ink);font-size:1.05rem}
        .brand:hover{text-decoration:none}
        .logo{width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,var(--primary),#7C73FF);
            display:grid;place-items:center;color:#fff;font-weight:800;font-size:.9rem}
        .nav-links{margin-left:auto;display:flex;align-items:center;gap:18px;font-size:.92rem}
        .nav-links a{color:var(--muted);font-weight:500}
        .nav-links a:hover{color:var(--ink);text-decoration:none}
        .nav-user{color:var(--ink);font-weight:600}
        
        /* Badge spécifique pour la caisse active exigé par le sujet */
        .caisse-badge{background:#EEF0FB;color:var(--primary);padding:4px 12px;border-radius:8px;font-weight:700;font-size:.85rem}

        .container{max-width:920px;margin:0 auto;padding:32px 20px 56px}
        .page-title{font-size:1.6rem;font-weight:700;letter-spacing:-.01em;margin:0 0 4px}
        .page-sub{color:var(--muted);margin:0 0 24px}

        .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);
            box-shadow:var(--shadow);padding:22px}

        .form-card{max-width:420px;margin:0 auto}
        .field{margin-bottom:14px}
        .field label{display:block;font-size:.85rem;font-weight:600;margin-bottom:6px;color:var(--ink)}
        .field input, .field select, .field textarea{width:100%;padding:11px 13px;border:1px solid var(--border);
            border-radius:10px;font:inherit;color:var(--ink);background:#fff;transition:border-color .15s,box-shadow .15s}
        .field textarea{min-height:130px;resize:vertical}
        .field input:focus, .field select:focus, .field textarea:focus{outline:none;border-color:var(--primary);
            box-shadow:0 0 0 3px rgba(79,70,229,.15)}

        .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 18px;
            border-radius:10px;border:1px solid transparent;font:inherit;font-weight:600;cursor:pointer;text-decoration:none}
        .btn-primary{background:var(--primary);color:#fff}
        .btn-primary:hover{background:var(--primary-dark);text-decoration:none}
        .btn-danger{background:var(--danger);color:#fff}
        .btn-danger:hover{background:#B42318;text-decoration:none}
        .btn-block{width:100%}
        .link-danger{color:var(--danger);font-size:.82rem;font-weight:500}
        .link-danger:hover{color:#B42318}

        .table-wrap{overflow-x:auto}
        table.data{width:100%;border-collapse:collapse;background:var(--surface);
            border:1px solid var(--border);border-radius:var(--radius);overflow:hidden}
        table.data th,table.data td{padding:12px 14px;text-align:left;border-bottom:1px solid var(--border);font-size:.9rem}
        table.data th{background:#FAFBFE;color:var(--muted);font-weight:600;font-size:.74rem;text-transform:uppercase;letter-spacing:.04em}
        table.data tr:last-child td{border-bottom:none}

        .alert{padding:11px 15px;border-radius:10px;margin-bottom:20px;font-size:.9rem;font-weight:500}
        .alert-error{background:#FDECEC;color:#B42318;border:1px solid #F6C9C6}
        .alert-success{background:#E7F6EC;color:#15803D;border:1px solid #BBE7C9}

        .muted-note{color:var(--muted);font-size:.85rem;margin-top:16px;text-align:center}
        .foot{max-width:920px;margin:0 auto;padding:0 20px 40px;color:var(--muted);font-size:.8rem}

        /* Classes utilitaires pour aligner les achats (Partie Haute / Basse) */
        .row{display:flex;gap:20px;margin-bottom:20px}
        .col-6{flex:1}

        @media (max-width:520px){.nav{flex-wrap:wrap;gap:12px}.nav-links{gap:14px;font-size:.85rem}.row{flex-direction:column}}
        @media (prefers-reduced-motion:reduce){*{transition:none!important}}
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="nav">
            <a href="<?php echo base_url('achat/accueil'); ?>" class="brand">
                Caisse
            </a>
            
            <?php if ($this->session->userdata('caisse_numero')): ?>
                <span class="caisse-badge">
                     <?php echo $this->session->userdata('caisse_numero'); ?>
                </span>
            <?php endif; ?>

            <div class="nav-links">
                <?php if ($this->session->userdata('logged_in')): ?>
                    <a href="<?php echo base_url('achat/accueil'); ?>">Choix Caisse</a>
                    <a href="<?php echo base_url('achat/saisie'); ?>">Saisie Achats</a>
                    <span class="nav-user"> <?php echo $this->session->userdata('nom'); ?></span>
                    <a href="<?php echo base_url('auth/logout'); ?>">Déconnexion</a> 
                <?php else: ?>
                    <a href="<?php echo base_url('auth/login'); ?>">Connexion</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main class="container">
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-error"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>

        <?php echo $view_content; ?>
    </main>

    <footer class="foot">
      Caisse <strong>Binôme : ETU004060 - ETU003912</strong>
    </footer>
</body>
</html>