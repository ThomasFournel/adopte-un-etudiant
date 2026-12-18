<?php

$id = $_GET["id"] ?? 0;

if ($id == 0 && isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student) {
    $id = $_SESSION["account"]->getID();
}

if ($id <= 0) {render404("L'identifiant donné est invalide"); exit;}

$student = new Models\Data\Student($id);
$studentPage = new Models\Data\StudentPage(0, $id);
try {
    (new Models\Database\StudentDatabase())->getByID($student);
    (new Models\Database\StudentPageDatabase())->getByStudentID($studentPage);
} catch (Exception $e) {
    render404($e->getMessage());
    exit;
}

$canEdit = isset($_SESSION["account"]) && $_SESSION["account"] instanceof Models\Data\Student && $_SESSION["account"]->getID() == $student->getID();
$error = [];

if ($canEdit) {
    if (isset($_POST["description"])) {
        try {
            $studentPage->setDescription($_POST["description"]);
        } catch (Exception $e) {
            $error["description"] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                (new Models\Database\StudentPageDatabase())->update($studentPage);
            } catch (Exception $e) {
                $error["global"] = $e->getMessage();
            }
        }
    } elseif (isset($_FILES["image"])) {
        try {
            $fileName = uploadImage($_FILES["image"], "/profile");
            $student->setProfilePicture($fileName);
        } catch (Exception $e) {
            $error["image"] = $e->getMessage();
        }

        if (empty($error)) {
            try {
                (new Models\Database\StudentDatabase())->update($student);
            } catch (Exception $e) {
                $error["global"] = $e->getMessage();
            }
        }
    }
}

if (!empty($error)) {
    var_dump($error);
    var_dump($_FILES);
}

renderView("profile", ["student" => $student, "studentPage" => $studentPage, "canEdit" => $canEdit]);