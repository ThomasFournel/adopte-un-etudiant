<?php ob_start() ?>
<h1 id="title">404</h1>

<?php if (isset($message)) : ?>
	<p id="message"><?=$message?></p>
<?php endif; ?>
<a id="link" href="/">Retour à l'accueil</a>

<?php
renderTemplate('default', [
	'title' => 'Error',
	'css' => '404',
	'content' => ob_get_clean(),
]);
?>