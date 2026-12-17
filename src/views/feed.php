<?php ob_start() ?>

<div id="feed__container">
    <?php foreach ($studentList as $student) {
        renderTemplate("card/student", ["student" => $student, "clickable" => true]);
    } ?>
</div>

<?php
renderTemplate('default', [
	'title' => 'Feed',
	'css' => 'feed',
    'header' => true,
    'footer' => true,
	'content' => ob_get_clean(),
]);
?>