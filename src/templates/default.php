<?php $is_student = isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student?>

<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/css/style.css" />
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="/assets/css/<?= $css ?>.css">
	<?php } ?>
	<title><?= isset($title) ? $title . ' - ' : '' ?>LaManu'Talents</title>
</head>

<body>
	<div id="top"></div>

	<main>
		<?php if (isset($header) && $header) {
			renderTemplate("header", ["is_student" => $is_student]);
		} ?>
		<?= $content ?>
	</main>

	<?php if (isset($footer) && $footer) {
		renderTemplate("footer");
	} ?>
</body>

<script type="module" src=" https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js "></script>
<script nomodule src=" https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js "></script>

<?php if (isset($header) && $header) : ?>
	<script src="/assets/js/header.js"></script>
<?php endif; ?>

</html>