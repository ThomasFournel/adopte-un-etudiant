<?php

namespace Models\Data;

use Exception;
use PDO;

class Professional extends Account {
    private string $saved_students;

    public function getSavedStudents() : array {return $this->saved_students;}

    public function setSavedStudents($saved_students = []) {
        $data = htmlspecialchars(implode(" ,", str_replace(",", "\,", $saved_students)));
        if (strlen($data) >= 256) throw new Exception("Le nombre de charactères est trop élevé");
        $this->saved_students = $data;
    }

    public function __construct(int $id = 0) {
        $this->setID($id);
    }
}