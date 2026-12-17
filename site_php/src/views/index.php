<?php ob_start(); ?>


<div id="top__content">
	<div id="logo">
		<img src="/assets/img/logo.png" alt="Logo site" />
	</div>

	<?php if (isset($_SESSION["account"])) :
		$account = $_SESSION["account"];
	?>
		<p id="welcome">Bienvenue <?=strtoupper($account->getLastName())?> <?=$account->getFirstName()?><p>
	<?php endif; ?>
</div>

<div id="content">
	<h2 class="content__title">Manu’Talents c’est quoi ?</h2>
	<p class="content__text">Il s’agit d’un site qui vous met en relation, ainsi que les étudiant de La Manu de Compiègne.</p>
	<h2 class="content__title">Comment ça marche ?</h2>
	<h3 class="content__sub-title">La page Swipe</h3>
	<p class="content__text">Vous devez swiper a gauche ou à droite selon le profil qui vous intéresse le plus, et s'il vous intéresse, vous le retrouverez dans vos éléments enregistrés.
	</p>
	<h3 class="content__sub-title">La page Feed</h3>
	<p class="content__text">Vous pouvez consulter les profils des étudiants qui vous intéressent dans cette page, vous avez la possibilité d'ajouter des filtres pour affiner vos recherches.</p>

	<div id="content__button__container">
		<?php if (isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student) : ?>
		<a class="content__button" href="/profile">Voir mon profil</a>
		<?php else : ?>
		<a class="content__button" href="/swipe">Swipe !</a>
		<a class="content__button" href="/feed">Feed !</a>
		<?php endif; ?>

		<?php if (!isset($_SESSION["account"])) :?>
			<a class="content__button" href="/account">Me connecter à un compte</a>
		<?php endif; ?>
	</div>
</div>

<?php
renderTemplate('default', [
	'title' => 'Acceuil',
	'css' => 'index',
    'footer' => true,
	'content' => ob_get_clean(),
]);
?>