<?php

if (isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Admin) {
    $studentList = (new Models\Database\StudentDatabase())->getAll();
    $professionalList = (new Models\Database\ProfessionalDatabase())->getAll();
    renderView("admin", ["studentList" => $studentList, "professionalList" => $professionalList]);
    exit;
}

render404();