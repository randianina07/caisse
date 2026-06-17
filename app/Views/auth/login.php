<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        :root{
            --bg:#F6F7FB;
            --surface:#FFFFFF;
            --ink:#16171F;
            --muted:#6B6F80;
            --border:#E6E8F0;
            --primary:#4F46E5;
            --primary-dark:#4338CA;
            --danger:#DC2626;
            --radius:14px;
            --shadow:0 1px 2px rgba(16,17,31,.04),0 8px 24px rgba(16,17,31,.06);
        }

        /* Base page */
        *{box-sizing:border-box}

        body{
            margin:0;
            background:var(--bg);
            color:var(--ink);
            font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        /* Card login */
        .card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            padding:22px;
        }

        .form-card{
            width:100%;
            max-width:420px;
        }

        /* Title */
        .page-title{
            font-size:1.6rem;
            font-weight:700;
            margin:0;
        }

        .page-sub{
            color:var(--muted);
            margin-top:4px;
            font-size:.9rem;
        }

        /* Form fields */
        .field{
            margin-bottom:14px;
        }

        .field label{
            display:block;
            font-size:.85rem;
            font-weight:600;
            margin-bottom:6px;
        }

        .field input{
            width:100%;
            padding:11px 13px;
            border:1px solid var(--border);
            border-radius:10px;
            font:inherit;
            transition:.15s;
        }

        .field input:focus{
            outline:none;
            border-color:var(--primary);
            box-shadow:0 0 0 3px rgba(79,70,229,.15);
        }

        /* Button */
        .btn{
            display:inline-flex;
            justify-content:center;
            align-items:center;
            width:100%;
            padding:11px 18px;
            border:none;
            border-radius:10px;
            font-weight:600;
            cursor:pointer;
        }

        .btn-primary{
            background:var(--primary);
            color:#fff;
        }

        .btn-primary:hover{
            background:var(--primary-dark);
        }

        /* Alert login */
        .alert{
            padding:11px 15px;
            border-radius:10px;
            margin-bottom:15px;
            font-size:.9rem;
        }

        .alert-error{
            background:#FDECEC;
            color:#B42318;
            border:1px solid #F6C9C6;
        }
    </style>
</head>
<body>
    <div class="card form-card">
        <div style="text-align: center; margin-bottom: 24px;">
            <h2 class="page-title">Connexion</h2>
            <p class="page-sub">Accès à l'interface de vente</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('auth/login') ?>">
            <div class="field">
                <label for="nom">Nom du caissier</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: caissier1" required>
            </div>
            
            <div class="field">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
            </div>
            
            <div style="margin-top: 24px;">
                <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
            </div>
        </form>
    </div>
</body>
</html>
