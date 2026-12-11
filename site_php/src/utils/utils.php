<?php
function redirectTo($path) {
	header('Location: ' . $path);
}

function renderTemplate($path, $data = []) {
	extract($data);
	require "templates/$path.php";
}
function renderView($path, $template = false, $data = []) {
	extract($data);
	require "views/$path.php";
}
