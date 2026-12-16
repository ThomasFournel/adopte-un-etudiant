<?php

namespace Models\Data;

use Exception;
use PDO;
use Database\StudentDatabase;

class StudentProject {
    private int $id;
    private int $student_id;
    private string $description;
    private string $image;

    public function getID() : int {return $this->id;}
    public function getStudentID() : int {return $this->student_id;}
    public function getStudent() : Student {return (new StudentDatabase())->getByID($this->student_id);}
    public function getDescription() : string {return $this->skills;}
    public function getImage() : string {return $this->experiences;}

    public function setID(int $id) {
        if (!empty($this->id) && $this->id != 0) throw new Exception("Un Identifiant est déjà donné");
        if ($id < 0) throw new Exception("Identifiant invalide");
        $this->id = $id;
    }

    private function setStudentID(int $student_id) {
        if ($student_id < 0) throw new Exception("Identifiant invalide");
        $this->student_id = $student_id;
    }

    public function setDescription($description = "") {
        if ($description == "") throw new Exception("Vous devez avoir une description");
        $this->description = htmlspecialchars($description);
    }

    public function setImage($image = "") {
        if ($image == "") throw new Exception("Vous devez avoir une image");
        if (strlen($image) >= 16) throw new Exception("Erreur de sauvegarde de votre image");
        $this->image = $image;
    }

    public function __construct(int $id = 0, int $student_id = 0) {
        $this->setID($id);
        $this->setStudentID($student_id);
    }
}