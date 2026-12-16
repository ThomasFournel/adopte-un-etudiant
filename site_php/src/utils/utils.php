<?php
function redirectTo($path) {
	header('Location: ' . $path);
}

function renderTemplate($path, $data = []) {
	extract($data);
	require "templates/$path.php";
}

function renderView($path, $data = []) {
	extract($data);
	require "views/$path.php";
}

function render404($message) {
	extract(["message" => $message]);
	require "views/404.php";
}

function uploadImage($file, $dir = "") {
	if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
		throw new Exception("Erreur lors de l'envoie de l'image");
	}

	// Check that it is an image and in an allowed format.
	$info = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
	$extensions = [
		'image/jpg' => 'jpg',
		'image/jpeg' => 'jpg',
		'image/png'  => 'png',
		'image/webp' => 'webp'
	];

	if (!isset($extensions[$info]) || getimagesize($file['tmp_name']) === false) {
		throw new Exception("Veuillez n'upload que des images au format JPEG, JPG, PNG, ou WebP");
	}

	// Store uploads somewhere not directly executable by the web server.
	$directory = dirname(__DIR__) . '/uploads' . $dir;
	if (!is_dir($directory)) {
		throw new Exception("Problème de connexion avec le dossier de sauvegarde.");
	}

	$filename = bin2hex(random_bytes(16)) . '.' . $extensions[$info];
	$destination = $directory . '/' . $filename;

	if (!move_uploaded_file($file['tmp_name'], $destination)) {
		throw new Exception("Erreur lors de l'envoie de l'image");
	}

	echo 'Saved as: ' . htmlspecialchars($filename, ENT_QUOTES, 'UTF-8');
}