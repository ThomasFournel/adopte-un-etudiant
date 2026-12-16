<?php

namespace Models\Database;

use Exception;
use PDO;
use Models\ConnectionPDO;
use Models\Data\StudentPage;

class StudentPageDatabase extends ConnectionPDO {

    /** Returns the specific Page with the given id */
    public function getByID(StudentPage $page) {
        $query = $this->db->prepare("SELECT * FROM `student_page` WHERE id = :id");
        $query->bindValue(':id', $page->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            self::giveDataToPage($data, $page);
        } else {
            throw new Exception("Compte non trouvé");
        }
    }

    public function create(StudentPage $page) {
        $query = $this->db->prepare("INSERT INTO `student_page`(`student_id`, `skills`, `experiences`, `tools`, `description`, `projects_order`) VALUES (:student_id, :skills, :experiences, :tools, :description, :projects_order)");
        $query->bindValue(':student_id', $page->getStudentID(), PDO::PARAM_INT);
        $query->bindValue(':skills', implode(", ",$page->getSkills()), PDO::PARAM_STR);
        $query->bindValue(':experiences', implode(", ",$page->getExperiences()), PDO::PARAM_STR);
        $query->bindValue(':tools', implode(", ",$page->getTools()), PDO::PARAM_STR);
        $query->bindValue(':description', $page->getDescription(), PDO::PARAM_STR);
        $query->bindValue(':projects_order', implode(", ",$page->getProjectsOrder()), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $page->setID($this->db->lastInsertId());
    }

    public function update(StudentPage $page) {
        $query = $this->db->prepare("UPDATE `student_page` SET `student_id`=:student_id, `skills`=:skills, `experiences`=:experiences, `tools`=:tools, `description`=:description, `projects_order`=:projects_order WHERE `id`=:id");
        $query->bindValue(':student_id', $page->getStudentID(), PDO::PARAM_INT);
        $query->bindValue(':skills', implode(", ",$page->getSkills()), PDO::PARAM_STR);
        $query->bindValue(':experiences', implode(", ",$page->getExperiences()), PDO::PARAM_STR);
        $query->bindValue(':tools', implode(", ",$page->getTools()), PDO::PARAM_STR);
        $query->bindValue(':description', $page->getDescription(), PDO::PARAM_STR);
        $query->bindValue(':projects_order', implode(", ",$page->getProjectsOrder()), PDO::PARAM_STR);
        $query->bindValue(':id', $page->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    public function remove(StudentPage $page) {
        $query = $this->db->prepare("DELETE FROM `student_page` WHERE `id` = :id");
        $query->bindValue(':id', $page->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    private static function giveDataToPage(array $data, StudentPage $page) {
        $page->setSkills(explode(", ",$data["skills"]));
        $page->setExperiences(explode(", ",$data["experiences"]));
        $page->setTools(explode(", ",$data["tools"]));
        $page->setDescription($data["description"]);
        $page->setProjectsOrder(explode(", ", $data["projects_order"]));
    }

}