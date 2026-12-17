<?php ob_start() ?>
<?php
$active = (isset($_POST["type"]) && in_array($_POST["type"], ["connection", "forgot_password", "creation"]))
    ? $_POST["type"] : "connection";
$old = fn($key) => htmlspecialchars($_POST[$key] ?? "", ENT_QUOTES);
?>

<?php if (isset($errors["global"])) :?>
    <p id="global-error"><?=$errors["global"]?></p>
<?php endif; ?>

<div id="logo">
    <img src="/assets/img/logo.png" alt="Logo site" />
</div>
<div id="form__bar">
    <div id="form__container">
        <form id="connection" method="post">
            <h2 class="form__title">Se connecter</h2>
            <div class="form__field">
                <label for="email" class="form__field__name">Email</label>
                <input type="email" name="email" class="input" required/>
                <?php if (isset($_POST["type"]) && $_POST["type"] == "connection" && isset($errors["email"])) :?>
                    <p class="error"><?=$errors["email"]?></p>
                <?php endif; ?>
            </div>
            <div class="form__field">
                <label for="password" class="form__field__name">Mot de passe</label>
                <input type="password" name="password" class="input" required/>
                <p class="swap" data-to="forgot_password">Mot de passe oublié</p>
            </div>
            <input type="hidden" name="type" value="connection">
            <button type="submit">Se connecter</button>
            <div class="form__swap-container">
                <p>Vous n'avez pas de compte ?</p>
                <p class="swap" data-to="creation">Créer un compte</p>
            </div>
        </form>

        <form class="hidden" id="forgot_password" method="post">
            <h2 class="form__title">Mot de passe oublié</h2>
            <div class="form__field">
                <label for="email" class="form__field__name">Email</label>
                <input type="email" name="email" class="input" required/>
                <?php if (isset($_POST["type"]) && $_POST["type"] == "forgot_password" && isset($errors["email"])) :?>
                    <p class="error"><?=$errors["email"]?></p>
                <?php endif; ?>
            </div>
            <input type="hidden" name="type" value="forgot_password">
            <button type="submit">Recevoir un mail</button>
            <p class="swap" data-to="connection">Retourner à la page de connexion</p>
        </form>

        <form class="hidden" id="creation" method="post">
            <h2 class="form__title">Créer un compte</h2>
            <div class="form__field">
                <label for="first_name" class="form__field__name">Nom</label>
                <input type="text" name="first_name" class="input" required/>
                <?php if (isset($_POST["type"]) && $_POST["type"] == "creation" && isset($errors["first_name"])) :?>
                    <p class="error"><?=$errors["first_name"]?></p>
                <?php endif; ?>
            </div>
            <div class="form__field">
                <label for="last_name" class="form__field__name">Prénom</label>
                <input type="text" name="last_name" class="input" required/>
                <?php if (isset($_POST["type"]) && $_POST["type"] == "creation" && isset($errors["last_name"])) :?>
                    <p class="error"><?=$errors["last_name"]?></p>
                <?php endif; ?>
            </div>
            <div class="form__field">
                <label for="email" class="form__field__name">Email</label>
                <input type="email" name="email" class="input" required/>
                <?php if (isset($_POST["type"]) && $_POST["type"] == "creation" && isset($errors["email"])) :?>
                    <p class="error"><?=$errors["email"]?></p>
                <?php endif; ?>
            </div>
            <div class="form__field">
                <label for="password" class="form__field__name">Mot de passe</label>
                <input type="password" name="password" class="input" required/>
            </div>
            <input type="hidden" name="type" value="creation">
            <button type="submit">S'inscrire</button>
            <div class="form__swap-container">
                <p >Vous avez déjà un compte ?</p>
                <p class="swap" data-to="connection">Se connecter</p>
            </div>
        </form>
    </div>
</div>

<script src="/assets/js/account.js"></script>

<?php
renderTemplate('default', [
	'title' => 'Compte',
	'css' => 'account',
	'content' => ob_get_clean(),
]);
?>
