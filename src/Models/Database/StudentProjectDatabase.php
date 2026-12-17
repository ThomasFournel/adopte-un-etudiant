<?php

namespace Models\Database;

use Exception;
use PDO;
use Models\ConnectionPDO;
use Models\Data\StudentProject;

class StudentProjectDatabase extends ConnectionPDO {

    /** Returns the specific Professional with the given id */
    public function getByID(StudentProject $project) {
        $query = $this->db->prepare("SELECT * FROM professional WHERE id = :id");
        $query->bindValue(':id', $project->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            $project->setID($data["id"]);
            self::giveDataToProject($data, $project);
        } else {
            throw new Exception("Projet non trouvé");
        }
    }

    /** Returns the specific Professional with the given student id */
    public function getByStudent(StudentProject $project) {
        $query = $this->db->prepare("SELECT * FROM `student_project` WHERE student_id = :student_id");
        $query->bindValue(':student_id', $project->getStudentID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            $projectList = [];
            foreach ($data as $project) {
                $projectList[] = self::createProjectFromData($data);
            }
            return $projectList;
        } else {
            throw new Exception("Aucun projet de trouvé");
        }
    }

    public function create(StudentProject $project) {
        $query = $this->db->prepare("INSERT INTO `student_project`(`student_id`, `description`, `experiences``) VALUES (:student_id, :description, :image)");
        $query->bindValue(':student_id', $project->getStudentID(), PDO::PARAM_INT);
        $query->bindValue(':description', $project->getDescription(), PDO::PARAM_STR);
        $query->bindValue(':image', $project->getImage(), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $project->setID($this->db->lastInsertId());
    }

    public function update(StudentProject $project) {
        $query = $this->db->prepare("UPDATE `student_project` SET `student_id`=:student_id, `description`=:description, `image`=:image WHERE `id`=:id");
        $query->bindValue(':student_id', $project->getStudentID(), PDO::PARAM_INT);
        $query->bindValue(':description', $project->getDescription(), PDO::PARAM_STR);
        $query->bindValue(':image', $project->getImage(), PDO::PARAM_STR);
        $query->bindValue(':id', $project->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    public function remove(StudentPage $page) {
        $query = $this->db->prepare("DELETE FROM `student_project` WHERE `id` = :id");
        $query->bindValue(':id', $page->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    private static function giveDataToProject(array $data, StudentPage $page) {
        $project->setDescription($data["description"]);
        $project->setImage($data["image"]);
    }

    private static function createProjectFromData(array $data) : StudentPage {
        $student = new StudentPage($data["id"], $data["student_id"]);
        self::giveDataToProject($data, $student);
        return $student;
    }

}