

<?= $this->section('title') ?>Connexion<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card form-card">
    <div style="text-align: center; margin-bottom: 24px;">
        <h2 class="page-title">Connexion</h2>
        <p class="page-sub">Accès à l'interface de vente</p>
    </div>

    <form method="post" action="<?= base_url('auth/login') ?>">
        <div class="field">
            <label for="nom">Nom du caissier</label>
            <input type="text" id="nom" name="nom" placeholder="Ex: caissier1" required>
        </div>
        
        <div class="field">
            <label for="mot_de_passe">Mot de passe (ex : caissier1)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="••••••••" required>
        </div>
        
        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>