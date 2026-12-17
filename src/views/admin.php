<?php ob_start() ?>

<div id="student__container">
    <?php foreach ($studentList as $student) {
        renderTemplate("card/student", ["student" => $student, "clickable" => true]);
    } ?>
</div>

<div id="professional__container">
    <?php foreach ($professionalList as $professional) {
        renderTemplate("card/professional", ["professional" => $professional]);
    } ?>
</div>

<form class="hidden" id="creation" method="post">
    <h2 class="form__title">Créer un étdiant</h2>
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
    <div class="form__field">
        <label for="grade_B1" class="form__field__name">B1</label>
        <input type="radio" name="grade" value="0" id="grade_B1" checked>
        <label for="grade_B2" class="form__field__name">B2</label>
        <input type="radio" name="grade" value="1" id="grade_B2">
    </div>
    <input type="hidden" name="type" value="creation">
    <button type="submit">Créer le compte</button>
</form>

<?php
renderTemplate('default', [
	'title' => 'Feed',
	'css' => 'feed',
	'content' => ob_get_clean(),
]);
?>