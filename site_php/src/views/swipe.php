<?php ob_start() ?>

<div id="swipe__container">
    <div class="swipe__wrap">
        <div id="swipe__stack">
            <?php foreach ($studentList as $student) {
                renderTemplate("card/student", ["student" => $student]);
            } ?>
        </div>
        <div class="hidden" id="swipe__end">
            <p class="swipe__end__title">Vous avez atteint la fin.</p>
            <p class="swipe__end__text">Vous êtes intéressé par 5 étudiants !</p>
            <form action="" method="post">
                <input type="hidden" id="liked_accounts" name="liked_accounts" value="">
                <button class="swipe__end__submit" type="submit">Enregistrer ces étudiants dans vos favoris</button>
            </form>
            <div id="swipe__restart">Repartir du début</div>
        </div>
    </div>
    <div class="swipe__action__container">
        <div class="swipe__action" id="swipe__pass">
            <ion-icon name="close-outline"></ion-icon>
        </div>
        <div class="swipe__action" id="swipe__like">
            <ion-icon name="checkmark-outline"></ion-icon>
        </div>
    </div>
</div>

<script src="assets/js/swipe.js"></script>

<?php
renderTemplate('default', [
	'title' => 'Swipe',
	'css' => 'swipe',
    'header' => true,
    'footer' => true,
	'content' => ob_get_clean(),
]);
?>