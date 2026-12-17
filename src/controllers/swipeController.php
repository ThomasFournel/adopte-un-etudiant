<?php

if (isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student) {
    render404("Vous n'êtes pas autorisé à acceder à cette page");
    exit;
}

if (!empty($_POST) && isset($_POST["liked_accounts"])) {
    $liked_accounts = explode(",", $_POST["liked_accounts"]);
    if (isset($_SESSION["account"])) {
        $account = $_SESSION["account"];
        $saved_students = $account->getSavedStudents();

        foreach ($liked_accounts as $id) {
            if (!in_array($saved_students)) {
                $saved_students[] = $id;
            }
        }

        $account->setSavedStudents($saved_students);
        (new Models\Database\ProfessionalDatabase())->update($account);
    } else {
        $_SESSION["liked_accounts"] = implode(",", $liked_accounts);
    }
}


$studentList = (new Models\Database\StudentDatabase())->getAll();

renderView("swipe", ["studentList" => $studentList]);