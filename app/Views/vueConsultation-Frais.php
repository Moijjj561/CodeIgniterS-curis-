<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/consultation.css'); ?>" /> 
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/styles.css'); ?>" /> 
    <title>Consultation des frais</title>
</head>
<body>
<div id="parent_consultation">
    <!-- Sidebar -->
    <aside class="aside_consultation">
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

    <!-- Section principale -->
    <div class="principal_section">
        <div class="titre_principal">
            <h1 class="title_consultation"><img src="<?php echo base_url('/public/assets/imgs/dollar.svg'); ?>" alt=""/>Consultation des frais</h1>
            <p class="subtitle_consultation">Consultez vos fiches de frais.</p>
        </div>

        <div class="selection_mois">
            <h2>Sélectionnez le mois pour lequel vous souhaitez afficher vos fiches de frais, et vos fiches hors
                forfaits</h2>
                <form action="postdata" method="POST">
                    <input type="month" id="mois_selection" name="SelectionMois" class="date_input" value="<?php echo date('Y-m'); ?>" required/>
                    <button type="submit" class="btn_valider">Valider</button>
                </form>
        </div>

        <!-- Section des fiches -->
        <div class="fiches_section">
            <h2 class="fiches_title_section">Fiches pour le mois de <span id="mois_affiche"><?php echo date("F Y"); ?></span>
            </h2>
            <!-- Tableau des frais forfaits -->
            <div class="table_container">
                <h3 class="table_title">Consultation des frais forfaits</h3>
                <table class="frais_table">
                    <thead class="frais_table">
                    <tr>
                        <th>Libellé</th>
                        <th>État</th>
                        <th>Date</th>
                        <th>Quantité</th>
                    </tr>
                    </thead>
                    <tbody id="forfaits_body">
                        <?php
                            foreach($resultatFF as $ligne) {
                                echo "<tr>";
                                    echo "<th>{$ligne->idfraisforfait}</th>";
                                    echo "<th>{$ligne->idvisiteur}</th>";
                                    echo "<th>{$ligne->mois}</th>";
                                    echo "<th>{$ligne->quantite}</th>";
                                    echo "</th>";
                                echo "</tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Tableau des frais hors forfaits -->
            <div class="table_container">
                </br>
                <h3 class="table_title">Consultation des frais hors forfaits</h3>
                <table class="frais_table">
                    <thead class="frais_table">
                    <tr>
                        <th>Libellé</th>
                        <th>État</th>
                        <th>Date</th>
                        <th>Montant</th>
                    </tr>
                    </thead>
                    <?php
                        foreach($resultatHF as $ligne) {
                            echo "<tr>";
                            echo "<th>{$ligne->libelle}</th>";
                            echo "<th>{$ligne->idVisiteur}</th>";
                            echo "<th>{$ligne->mois}</th>";
                            echo "<th>{$ligne->montant}</th>";
                            echo "</tr>";
                        }
                    ?>
                    </thead>
                    <tbody class="hors_forfaits_body">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>