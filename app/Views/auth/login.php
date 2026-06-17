
<?= $this->section('title') ?>Connexion<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="page-title">Connexion</h1>

<div class="card form-card">
    <form method="post" action="/login">
        <div class="field">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" placeholder="caissier1" required>
        </div>
        <div class="field">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" placeholder="caissier1" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
    </form>
</div>
<?= $this->endSection() ?>
