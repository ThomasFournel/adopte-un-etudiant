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
    public function getSkills() : array {return $this->skills;}
    public function getExperiences() : array {return $this->experiences;}
    public function getTools() : array {return $this->tools;}
    public function getDescription() : string {return $this->description;}
    public function getProjectsOrder() : array {return $this->projects_order;}

    public function setID(int $id) {
        if (!empty($this->id) && $this->id != 0) throw new Exception("Un Identifiant est déjà donné");
        if ($id < 0) throw new Exception("Identifiant invalide");
        $this->id = $id;
    }

    private function setStudentID(int $student_id) {
        if ($student_id < 0) throw new Exception("Identifiant invalide");
        $this->student_id = $student_id;
    }

    public function setSkills($skills = []) {
        if (empty($skills)) throw new Exception("Vous devez avoir des compétences");
        if (sizeof($skills) > 3) throw new Exception("Vous ne pouvez pas avoir plus de 3 compétences");
        $data = htmlspecialchars(implode(", ", str_replace(",", "\,", $skills)));
        if (strlen($data) >= 1024) throw new Exception("Le nombre de charactères est trop élevé");
        $this->skills = $data;
    }

    public function setExperiences($experiences = []) {
        if (empty($experiences)) throw new Exception("Vous devez avoir des compétences");
        $data = htmlspecialchars(implode(", ", str_replace(",", "\,", $experiences)));
        if (strlen($data) >= 1024) throw new Exception("Le nombre de charactères est trop élevé");
        $this->experiences = $data;
    }

    public function setTools($tools = []) {
        if (empty($tools)) throw new Exception("Vous devez avoir des compétences");
        $data = htmlspecialchars(implode(", ", str_replace(",", "\,", $tools)));
        if (strlen($data) >= 256) throw new Exception("Le nombre de charactères est trop élevé");
        $this->tools = $data;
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