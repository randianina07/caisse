<?= $this->extend('layout') ?>

<?= $this->section('title') ?>Saisie Achat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    
    <div class="col-6">
        <div class="card">
            <h2 class="page-title" style="font-size: 1.3rem; margin-bottom: 16px;"> Saisir un article</h2>
            
            <form action="<?= base_url('achat/inserer_achat') ?>" method="POST">
                
                <div class="field">
                    <label for="produit_id">Désignation du produit</label>
                    <select name="produit_id" id="produit_id" required>
                        <option value="" disabled selected>-- Sélectionner le produit --</option>
                        
                        <?php if(!empty($produits)): ?>
                            <?php foreach($produits as $produit): ?>
                                <option value="<?= $produit->id ?>" <?= ($produit->quantite_stock <= 0) ? 'disabled' : '' ?>>
                                    <?= esc($produit->designation) ?> — <?= number_format($produit->prix, 0, ',', ' ') ?> Ar (Stock: <?= $produit->quantite_stock ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>Aucun produit disponible</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="quantite">Quantité </label>
                    <input type="number" name="quantite" id="quantite" min="1" value="1" required>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary btn-block">
                         Ajouter
                    </button>
                </div>
                
            </form>
        </div>
    </div>

    <div class="col-6">
        <div class="card" style="height: 100%; display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 class="page-title" style="font-size: 1.3rem; margin-bottom: 16px;"> Le panier du client actuel</h2>
                
                <div class="table-wrap">
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th style="text-align: center;">Qté</th>
                                <th style="text-align: right;">P.U</th>
                                <th style="text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $grand_total = 0;
                            if(!empty($panier)): 
                                foreach($panier as $item): 
                                    $sous_total = $item->quantite * $item->prix_unitaire;
                                    $grand_total += $sous_total;
                            ?>
                                    <tr>
                                        <td><strong><?= esc($item->designation) ?></strong></td>
                                        <td style="text-align: center;"><?= $item->quantite ?></td>
                                        <td style="text-align: right;"><?= number_format($item->prix_unitaire, 0, ',', ' ') ?> Ar</td>
                                        <td style="text-align: right; font-weight: 600;"><?= number_format($sous_total, 0, ',', ' ') ?> Ar</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--muted); padding: 30px 10px;">
                                        Le panier est vide.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($grand_total > 0): ?>
                <div style="margin-top: 20px; border-top: 1px dashed var(--border); padding-top: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <span style="font-weight: 600; color: var(--muted);">NET À PAYER :</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: var(--primary);"><?= number_format($grand_total, 0, ',', ' ') ?> Ar</span>
                    </div>
                    
                    <form action="<?= base_url('achat/cloturer_achat') ?>" method="POST">
                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Voulez-vous vraiment clôturer et encaisser cet achat ?');">
                             Clôturer l'achat
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<?= $this->endSection() ?>