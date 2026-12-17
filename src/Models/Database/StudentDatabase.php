<?php

namespace Models\Database;

use Exception;
use PDO;
use Models\ConnectionPDO;
use Models\StudentFilters;
use Models\Data\Student;

class StudentDatabase extends ConnectionPDO {

    /** Returns the specific Students with the given id */
    public function getByID(Student $student) {
        $query = $this->db->prepare("SELECT * FROM student WHERE id = :id");
        $query->bindValue(':id', $student->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            self::giveDataToStudent($data, $student);
        } else {
            throw new Exception("Étudiant non trouvé");
        }
    }

    /** Returns the specific Students with the given email */
    public function getByEmail(Student $student) {
        $query = $this->db->prepare("SELECT * FROM student WHERE email = :email");
        $query->bindValue(':email', $student->getEmail(), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            $student->setID($data["id"]);
            self::giveDataToStudent($data, $student);
        } else {
            throw new Exception("Étudiant non trouvé");
        }
    }

    /** Returns a list of all Students */
    public function getAll() : array {
        $query = $this->db->prepare("SELECT * FROM student WHERE 1");

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            $studentList = [];
            foreach ($data as $student) {
                $studentList[] = self::createStudentFromData($student);
            }
            return $studentList;
        } else {
            throw new Exception("Aucun étudiant de trouvé");
        }
    }

    /**
        Returns a list of Student filtered with the given filters
        * @param $filters filters to search with
    */
    public function getByFilters(StudentFilters $filters) : array {
        $sqlData = $filters->getSQL("SELECT * FROM student");

        $query = $this->db->prepare($sqlData["sql"]);

        foreach ($sqlData["boundValues"] as $key => $value) {
            $query->bindValue($key, $value["value"], $value["type"]);
        }

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            $studentList = [];
            foreach ($data as $student) {
                $studentList[] = self::createStudentFromData($student);
            }
            return $studentList;
        } else {
            throw new Exception("Aucun étudiant de trouvé");
        }
    }

    public function create(Student $student) {
        $query = $this->db->prepare("INSERT INTO `student`(`last_name`, `first_name`, `email`, `password`, `grade`) VALUES (:last_name, :first_name, :email, :password, :grade)");
        $query->bindValue(':last_name', $student->getLastName(), PDO::PARAM_STR);
        $query->bindValue(':first_name', $student->getFirstName(), PDO::PARAM_STR);
        $query->bindValue(':email', $student->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':grade', $student->getGrade() == "B2" ? 1 : 0, PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $student->setID($this->db->lastInsertId());
    }

    public function update(Student $student) {
        $query = $this->db->prepare("UPDATE `student` SET `last_name`=:last_name,`first_name`=:first_name,`email`=:email,`password`=:password,`profile_picture`=:profile_picture,`wants_stage`=:wants_stage,`wants_alternance`=:wants_alternance,`spe`=:spe,`grade`=:grade WHERE `id`=:id");
        $query->bindValue(':last_name', $student->getLastName(), PDO::PARAM_STR);
        $query->bindValue(':first_name', $student->getFirstName(), PDO::PARAM_STR);
        $query->bindValue(':email', $student->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':password', $student->getPassword(), PDO::PARAM_STR);
        $query->bindValue(':profile_picture', $student->getProfilePicture(), PDO::PARAM_STR);
        $query->bindValue(':wants_stage', $student->wantsStage(), PDO::PARAM_BOOL);
        $query->bindValue(':wants_alternance', $student->wantsAlternance(), PDO::PARAM_BOOL);
        $query->bindValue(':spe', $student->getSpe(), PDO::PARAM_STR);
        $query->bindValue(':grade', $student->getGrade() == "B2" ? 1 : 0, PDO::PARAM_INT);
        $query->bindValue(':id', $student->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    public function remove(Student $student) {
        $query = $this->db->prepare("DELETE FROM `student` WHERE `id` = :id");
        $query->bindValue(':id', $student->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    private static function giveDataToStudent(array $data, Student $student) {
        $student->setLastName($data["last_name"]);
        $student->setFirstName($data["first_name"]);
        $student->setEmail($data["email"]);
        $student->setHashedPassword($data["password"]);
        $student->setProfilePicture($data["profile_picture"]);
        $student->setWantsStage($data["wants_stage"]);
        $student->setWantsAlternance($data["wants_alternance"]);
        if (!empty($data["spe"])) {
            $student->setSpe($data["spe"]);
        }
        $student->setGrade($data["grade"] == 1);
    }

    private static function createStudentFromData(array $data) : Student {
        $student = new Student($data["id"]);
        self::giveDataToStudent($data, $student);
        return $student;
    }
}