<?php ob_start() ?>

<?php
try {
    $picture = $student->getProfilePicture();
} catch (Exception $e) {
    ob_clean();
    render404($e->getMessage());
    exit;
}
$speNames = ["dev" => "Développeur", "crea" => "Créateur/Designer", "market" => "Markéting", "" => ""];
?>

<div class="student__image">
    <img src="<?= $picture != "" ? "/uploads/profile/" . $picture : "/assets/img/default_profile_picture.webp" ?>" alt="image etudiant"/>
    <?php if ($canEdit) : ?>
        <form id="student__image__form" method="post" enctype="multipart/form-data">
            <input type="file" id="student__image__upload" name="image" accept=".png,.jpg,.jpeg,.webp">
        </form>
        <script src="/assets/js/profile.js"></script>
    <?php endif; ?>
</div>

<div class="student__container">
    <div class="student--scroll">
        <div class="student__info">
            <p class="student__category__title">Profil étudiant</p>
            <div>
                <p id="student__name">Nom : <?= ucwords($student->getFirstName() . " ". $student->getLastName()) ?></p>
                <p id="student__grade">Niveau : <?= $student->getGrade() ?></p>

                <?php if ($student->getSpe() != "") :?>
                <p  id="student__spe">Spécialité : <?= ($student->getGrade() == "B1" ? "Souhaite s'orienter vers " : "") . $speNames[$student->getSpe()] ?></p>
                <?php endif; ?>

                <p>Contact : <?= $student->getEmail() ?></p>
            </div>
        </div>
        <div class="student__description">
            <p class="student__category__title">Description</p>
            <?php if ($canEdit) : ?>
                <form class="student__description__text" action="" method="post">
                    <textarea name="description"><?=$studentPage->getDescription()?></textarea>
                    <button type="submit">Enregistrer</button>
                </form>
            <?php else : ?>
                <div class="student__description__text">
                    <?= "<p>" . str_replace("\n", "</p><p>", $studentPage->getDescription()) . "</p>" ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
renderTemplate('default', [
	'title' => 'Profile',
	'css' => 'profile',
    'header' => true,
    'footer' => true,
	'content' => ob_get_clean(),
]);
?>