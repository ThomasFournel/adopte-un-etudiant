<?php

use Models\Data\Professional;
use Models\Data\Student;

use Models\Database\ProfessionalDatabase;
use Models\Database\StudentDatabase;

$errors = [];
if (isset($_POST)) {
    if (isset($_POST["email"]) && isset($_POST["password"])) {
        $isStudent = str_ends_with($_POST["email"], "@lamanu-student.fr");

        if ($_POST["type"] == "creation") {
            if ($isStudent) {
                $errors["email"] = "Vous ne pouvez pas créer de compte étudiant. Si vous n'avez pas de compte, veuillez contacter un administrateur";

            } else {
                $account = new Professional();

                try {
                    $account->setLastName($_POST["last_name"]);
                } catch (\Exception $e) {
                    $errors["lastname"] = $e->getMessage();
                }

                try {
                    $account->setFirstName($_POST["first_name"]);
                } catch (\Exception $e) {
                    $errors["firstname"] = $e->getMessage();
                }

                try {
                    $account->setEmail($_POST["email"]);
                } catch (\Exception $e) {
                    $errors["email"] = $e->getMessage();
                }

                try {
                    $account->setPassword($_POST["password"]);
                } catch (\Exception $e) {
                    $errors["password"] = $e->getMessage();
                }

                try {
                    (new ProfessionalDatabase())->create($account);
                } catch (\Exception $e) {
                    $errors["global"] = $e->getMessage();
                }

                $_SESSION["account"] = $account;
            }
        } elseif ($_POST["type"] == "connection") {
            if ($isStudent) {
                $account = new Student();

                try {
                    $account->setEmail($_POST["email"]);
                } catch (\Exception $e) {
                    $errors["email"] = $e->getMessage();
                }

                (new StudentDatabase())->getByEmail($account);

                if (!$account->isPasswordCorrect($_POST["password"])) {
                    $errors["password"] = "Mot de passe incorrect";
                } else {
                    $_SESSION["account"] = $account;
                }

            } else {
                $account = new Professional();

                try {
                    $account->setEmail($_POST["email"]);
                } catch (\Exception $e) {
                    $errors["email"] = $e->getMessage();
                }

                (new ProfessionalDatabase())->getByEmail($account);

                if (!$account->isPasswordCorrect($_POST["password"])) {
                    $errors["password"] = "Mot de passe incorrect";
                } else {
                    $_SESSION["account"] = $account;
                    $_SESSION["test"] = 1;
                }
            }

            }
    }
}

var_dump($errors);

renderView('account', ["errors" => $errors]);