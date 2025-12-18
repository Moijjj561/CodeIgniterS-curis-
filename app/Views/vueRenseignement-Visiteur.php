<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/renseignement.css'); ?>"/>
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/success-popover.css'); ?>"/>
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/styles.css'); ?>"/>
    <script src="<?php echo base_url('/public/assets/styles/success-popover.css'); ?>" defer></script>
    <title>Renseignement Fiche Frais</title>
</head>
<body>
<div id="parent_renseignement">
    <!-- Coté Gauche du site avec les différents assets -->
    <aside class="aside_renseignement">
        <!-- Logo GSB avec lien pour le retour à la page de connexion-->
        <a href="getdata?action=déconnexion">
            <img src="<?php echo base_url('/public/assets/imgs/Logo_GSB.svg'); ?>" alt="logo GSB" class="logo_GSB"/>
        </a>
        <nav class="side_bar">
            <ul class="link_side_bar">
                <li>
                    <a href="getdata?action=consultation" class="link_page_2"><img src="<?php echo base_url('/public/assets/imgs/dollar.svg'); ?>" alt=""/>Consultation de
                        frais</a>
                </li>
                <li>
                    <a href="getdata?action=renseignement" class="link_page"><img src="<?php echo base_url('/public/assets/imgs/dollar.svg'); ?>"
                                                                                  alt=""/>Renseignement de Frais</a>
                </li>
            </ul>
        </nav>
    </aside>
    <div class="principal_section">
        <div class="titre_principal">
            <h1 class="title_renseignement"><img src="<?php echo base_url('/public/assets/imgs/dollar.svg'); ?>" alt=""/>Renseignement de vos fiches
                de frais</h1>
            <p class="subtitle_renseignement">Renseignez vos fiches de frais pour le mois de <span id="current-month"><?php echo date('F Y'); ?></span>.</p>
        </div>

        <!-- Section des frais -->
        <div class="frais_container">
            <!-- Frais Hors Forfaits -->
            <div class="frais_box_hors_forfait">
                <h2 class="frais_title">Frais Hors Forfaits : </h2>
                <div class="frais_form">
                    <form id="frais-hors-forfaits-form" method="post" action="postdata">
                        <div class="form_inputs">
                            <label for="date"></label><input type="date" id="date" name="date" placeholder="Date (JJ/MM/AAAA)" class="form_input" required/>
                            <label for="libelle"></label><input type="text" id="libelle" name="libelle" placeholder="Libellé" class="form_input" required/>
                            <label for="montant"></label><input type="text" id="montant" name="montant" placeholder="Montant" class="form_input" required/>
                            <button type="submit" name="submit_hors_forfait" class="btn_valider">Valider</button>
                        </div>
                    </form>
                </div>

                <!-- Affichage des frais hors forfait existants -->
                <h3 class="title_frais_affichage">Frais déjà enregistrés :</h3>
                <div class="frais_list">
                </div>
            </div>

            <?php
            //
            ?>
            
            <!-- Frais Forfaitisés -->
            <div class="frais_box">
                <h2 class="frais_title">Frais Forfaitisés :</h2>
                <div class="frais_table_container">
                    <form id="frais-forfaitises-form" method="post" action="postdata">
                        <table class="frais_table">
                            <thead>
                            <tr>
                                <th>Libellé</th>
                                <th>Quantité</th>
                                <th>Montant</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                                <?php $i = 0;
                                foreach($donneesStatToLoad as $ligne):
                                $name = "quantite".$i; ?>
                                
                                
                                    <tr>
                                        <td><?= $ligne->libelle ?></td>
                                        <td>
                                            <input type="number"
                                                name="<?php echo $name; ?>"
                                                class="qte_input"
                                                value="<?= isset($ligne->name) ? $ligne->name : '0' ?>" required/>
                                            <input type="hidden"
                                                name="idFraisForfait[]"
                                                value="<?= isset($ligne->idFraisForfait) ? $ligne->idFraisForfait : (isset($ligne->idfraisforfait) ? $ligne->idfraisforfait : '') ?>"/>
                                        </td>
                                        <td class="montant" data-montant="<?= $ligne->montant ?>"><?= $ligne->montant ?></td>
                                        <td class="total">0,00 €</td>
                                    </tr>
                                <?php $i++; endforeach; ?>
                            </tbody>
                        </table>
                        <div class="btn_container">
                            <button type="submit" name="submit_forfait" class="btn_valider btn_full">Valider</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const qteInputs = document.querySelectorAll('.qte_input');

        qteInputs.forEach(input => {
            input.addEventListener('input', function () {
                const qte = parseFloat(this.value) || 0;

                const row = this.closest('tr');
                const montant = parseFloat(row.querySelector('.montant').dataset.montant) || 0;

                const total = qte * montant;
                const totalCell = row.querySelector('.total');
                totalCell.textContent = total.toFixed(2).replace('.', ',') + ' €';
            });
        });
    });
</script>
</body>
</html>