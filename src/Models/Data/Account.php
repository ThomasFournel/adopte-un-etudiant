<?php

namespace Models\Data;

use Exception;
use PDO;

abstract class Account {
    private int $id;
    private string $last_name;
    private string $first_name;
    private string $email;
    private string $password;

    public function getID() : int {return $this->id;}
    public function getLastName() : string {return $this->last_name;}
    public function getFirstName() : string {return $this->first_name;}
    public function getEmail() : string {return $this->email;}
    public function getPassword() : string {return $this->password;}

    public function setID(int $id) {
        if (!empty($this->id) && $this->id != 0) throw new Exception("Un Identifiant est déjà donné");
        if ($id < 0) throw new Exception("Identifiant invalide");
        $this->id = $id;
    }

    private static $allowedCharacters = '/\A[\p{L}\p{N} ]+\z/u';

    public function setLastName($last_name = "") {
        if ($last_name == "") throw new Exception("Vous devez avoir un nom de famille");
        if (strlen($last_name) >= 128) throw new Exception("Votre nom de famille ne doit pas dépasser 128 charactères");
        if (!preg_match(self::$allowedCharacters, $last_name)) throw new Exception("Votre nom de famille ne peut pas contenir de caractères spéciaux");
        $this->last_name = htmlspecialchars($last_name);
    }

    public function setFirstName($first_name = "") {
        if ($first_name == "") throw new Exception("Vous devez avoir un prénom");
        if (strlen($first_name) >= 128) throw new Exception("Votre prénom ne doit pas dépasser 128 charactères");
        if (!preg_match(self::$allowedCharacters, $first_name)) throw new Exception("Votre prénom ne peut pas contenir de caractères spéciaux");
        $this->first_name = htmlspecialchars($first_name);
    }

    public function setEmail($email = "") {
        if ($email == "") throw new Exception("Vous devez avoir une adresse mail");
        if (strlen($email) >= 128) throw new Exception("Votre adresse mail ne doit pas dépasser 128 charactères");
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new Exception("Votre adresse mail n'est pas valide");
        $this->email = htmlspecialchars($email);
    }

    private static $password_pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[_\-@$!%*?&]).+$/';
    public function setPassword($password = "") {
        if ($password == "") throw new Exception("Vous devez avoir un mot de passe");
        if (strlen($password) >= 128) throw new Exception("Votre mot de passe ne doit pas dépasser 255 charactères");
        if (!preg_match(self::$password_pattern, $password)) throw new Exception("Votre mot de passe doit contenir une minusule, une majuscule, un chiffre et un charactère spécial");
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    public function setHashedPassword($password = "") {
        if ($password == "") throw new Exception("Vous devez avoir un mot de passe");
        if (strlen($password) >= 128) throw new Exception("Votre mot de passe ne doit pas dépasser 255 charactères");
        $this->password = $password;
    }

    public function isPasswordCorrect(string $password) : bool {
        return password_verify($password, $this->password);
    }
}