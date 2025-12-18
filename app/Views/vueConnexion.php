<?php

// On démarre la session en début de chaque page
session_start();

//On enregistre notre token
$token = bin2hex(random_bytes(32));
$_SESSION['token'] = $token;

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/connexion.css'); ?>" /> 
    <link rel="stylesheet" href="<?php echo base_url('/public/assets/styles/styles.css'); ?>" /> 
    <title>Accueil - Galaxy Swiss Bourdin</title>
</head>

<body>
<!-- Page de connexion lors de l'arriver sur le site -->
<section id="parent_connexion">
    <!-- Coté Gauche du site avec les différents assets -->
    <aside class="aside_connexion">
        <img src="<?php echo base_url('/public/assets/imgs/Logo_GSB.svg'); ?>" alt="logo GSB" class="Logo_GSB"/>
        <img src="<?php echo base_url('/public/assets/imgs/Doctors.svg'); ?>" alt="Image Doctors" class="logo_doc"/>
    </aside>
    <!-- Coté droit du site avec la partie connexion pour les différents utilisateurs -->
    <!-- Méthode Post pour le form-->
    <div class="connexion_forms">
        <form action="postdata" method="POST" class="form_connexion">
            <div class="text_forms">
                <!-- Titre et sous-titre de la partie connexion -->
                <p class="title_forms">👋 Bienvenue !</p>
                <p class="subtitle_forms">Connectez-vous à votre espace.</p>
            </div>
            <!-- Div pour les Input pour la connexion -->
            <!-- Les iditenfiants des différents inputs nous servirons pour le PHP dans le futur  -->
            <div class="input_forms">
                <div class="user">
                    <label for="identifiant" class="ide">Nom d'utilisateur</label>
                    <input type="text" id="identifiant" name="ide" required/>
                </div>
                <div class="psswd_user">
                    <label for="passwd" class="psswd">Mot de passe</label>
                    <input type="password" id="passwd" name="passwd" required/>
                </div>
            </div>
            <button type="submit" class="button_redirection"> Connexion</button>
            <input type="hidden" name="token" id="token" value="<?php echo $token; ?>" />
        </form>
    </div>
</section>
</body>
</html>
