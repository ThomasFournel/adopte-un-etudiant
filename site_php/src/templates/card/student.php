<?php
try {
    $picture = $student->getProfilePicture();
    $studentPageData = new Models\Data\StudentPage(0, $student->getID());
    ((new Models\Database\StudentPageDatabase)->getDescriptionByStudentID($studentPageData));
} catch (Exception $e) {
    echo $e->getMessage();
    exit;
}
$speNames = ["dev" => "Développeur", "crea" => "Créateur/Designer", "market" => "Markéting", "" => ""];
?>

<div class="account__card" data-id="<?=$student->getID()?>"
<?php if (isset($clickable) && $clickable) : ?> onclick="window.open('/profile?id=<?=$student->getID()?>', '_self')" <?php endif; ?>
>
    <div class="account__card__spe spe--<?=$student->getSpe()?>">
        <p><?=$speNames[$student->getSpe()]?></p>
    </div>
    <div class="account__card__image">
        <img alt="Photo de profile"
        src='<?= $picture != "" ? "/uploads/profile/" . $picture : "/assets/img/default_profile_picture.webp" ?>'
        >
    </div>
    <div class="account__card__info">
        <p class="account__card__name"><?= ucwords($student->getFirstName() . " ". $student->getLastName()) ?></p>
    </div>
    <div class="account__card__description"><?=$studentPageData->getDescription()?></div>
</div>