<?php

namespace Models\Data;

use Exception;
use PDO;
use Database\StudentDatabase;

class StudentPage {
    private int $id;
    private int $student_id;
    private string $skills;
    private string $experiences;
    private string $tools;
    private string $description;
    private string $projects_order;

    public function getID() : int {return $this->id;}
    public function getStudentID() : int {return $this->student_id;}
    public function getStudent() : Student {return (new StudentDatabase())->getByID($this->student_id);}
    public function getSkills() : string {return $this->skills;}
    public function getExperiences() : string {return $this->experiences;}
    public function getTools() : string {return $this->tools;}
    public function getDescription() : string {return $this->description;}
    public function getProjectsOrder() : string {return $this->projects_order;}

    public function setID(int $id) {
        if (!empty($this->id) && $this->id != 0) throw new Exception("Un Identifiant est déjà donné");
        if ($id < 0) throw new Exception("Identifiant invalide");
        $this->id = $id;
    }

    private function setStudentID(int $student_id) {
        if ($student_id < 0) throw new Exception("Identifiant invalide");
        $this->student_id = $student_id;
    }

    public function setSkills(string $skills) {
        if (empty($skills)) throw new Exception("Vous devez avoir des compétences");
        if (strlen($skills) >= 1024) throw new Exception("Le nombre de charactères est trop élevé");
        $this->skills = $skills;
    }

    public function setExperiences(string $experiences) {
        if (empty($experiences)) throw new Exception("Vous devez avoir des compétences");
        if (strlen($experiences) >= 1024) throw new Exception("Le nombre de charactères est trop élevé");
        $this->experiences = $experiences;
    }

    public function setTools(string $tools) {
        if (empty($tools)) throw new Exception("Vous devez avoir des compétences");
        if (strlen($tools) >= 256) throw new Exception("Le nombre de charactères est trop élevé");
        $this->tools = $tools;
    }

    public function setDescription($description = "") {
        if ($description == "") throw new Exception("Vous devez avoir une description");
        $this->description = htmlspecialchars($description);
    }

    public function setProjectsOrder($projects_order = []) {
        $data = htmlspecialchars(implode(", ", str_replace(",", "\,", $projects_order)));
        if (strlen($data) >= 256) throw new Exception("Le nombre de charactères est trop élevé");
        $this->projects_order = $data;
    }

    public function __construct(int $id = 0, int $student_id = 0) {
        $this->setID($id);
        $this->setStudentID($student_id);
    }
}