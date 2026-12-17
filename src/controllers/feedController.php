<?php

if (isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student) {
    render404("Vous n'êtes pas autorisé à acceder à cette page");
    exit;
}

$filters = new Models\StudentFilters();
$studentList = (new Models\Database\StudentDatabase())->getByFilters($filters);

renderView("feed", ["studentList" => $studentList]);