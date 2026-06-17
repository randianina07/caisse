<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Choix de la Caisse<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="form-card card">
    <div style="text-align: center; margin-bottom: 24px;">
        <h2 class="page-title">Choix de Caisse</h2>
        <p class="page-sub">Veuillez sélectionner votre caisse de travail pour commencer.</p>
    </div>

    <form action="<?= base_url('achat/choisir_caisse') ?>" method="POST">
        
        <div class="field">
            <label for="caisse_id">Numéro de Caisse</label>
            <select name="caisse_id" id="caisse_id" required>
                <option value="" disabled selected> Choisir une caisse </option>
                
                <?php if(!empty($caisses)): ?>
                    <?php foreach($caisses as $caisse): ?>
                        <option value="<?= $caisse->id ?>">
                            <?= $caisse->numero ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="" disabled>Aucune caisse disponible</option>
                <?php endif; ?>
            </select>
        </div>

        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary btn-block">
                Valider 
            </button>
        </div>
        
    </form>

</div>
<?= $this->endSection() ?>