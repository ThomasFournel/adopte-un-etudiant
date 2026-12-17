<?php

namespace Models\Data;

use Exception;
use PDO;

class Admin {
    private int $id;
    private string $name;
    private string $password;

    public function getID() : int {return $this->id;}
    public function getName() : string {return $this->name;}

    public function setID(int $id) {
        if (!empty($this->id) && $this->id != 0) throw new Exception("Un Identifiant est déjà donné");
        if ($id < 0) throw new Exception("Identifiant invalide");
        $this->id = $id;
    }

    private static $allowedCharacters = '/\A[\p{L}\p{N} ]+\z/u';

    public function setName($name = "") {
        if ($name == "") throw new Exception("Vous devez avoir un nom de famille");
        if (strlen($name) >= 128) throw new Exception("Votre nom de famille ne doit pas dépasser 128 charactères");
        if (!preg_match(self::$allowedCharacters, $name)) throw new Exception("Votre nom de famille ne peut pas contenir de caractères spéciaux");
        $this->name = htmlspecialchars($name);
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

    public function __construct(int $id = 0) {
        $this->setID($id);
    }
}