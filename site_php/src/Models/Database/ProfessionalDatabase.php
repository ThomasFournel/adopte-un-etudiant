<?php

namespace Models\Database;

use Exception;
use PDO;
use Models\ConnectionPDO;
use Models\Data\Professional;

class ProfessionalDatabase extends ConnectionPDO {

    /** Returns the specific Professional with the given id */
    public function getByID(Professional $professional) {
        $query = $this->db->prepare("SELECT * FROM professional WHERE id = :id");
        $query->bindValue(':id', $professional->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            self::giveDataToProfessional($data, $professional);
        } else {
            throw new Exception("Compte non trouvé");
        }
    }

    /** Returns the specific Professional with the given email */
    public function getByEmail(Professional $professional) {
        $query = $this->db->prepare("SELECT * FROM professional WHERE email = :email");
        $query->bindValue(':email', $professional->getEmail(), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            $professional->setID($data["id"]);
            self::giveDataToProfessional($data, $professional);
        } else {
            throw new Exception("Compte non trouvé");
        }
    }

    /** Returns a list of all Professionals */
    public function getAll() : array {
        $query = $this->db->prepare("SELECT * FROM professional WHERE 1");

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetchAll(PDO::FETCH_ASSOC);
        if ($data) {
            $professionalList = [];
            foreach ($data as $professional) {
                $professionalList[] = self::createProfessionalFromData($professional);
            }
            return $professionalList;
        } else {
            throw new Exception("Aucun compte de trouvé");
        }
    }

    public function create(Professional $professional) {
        $query = $this->db->prepare("INSERT INTO `professional`(`last_name`, `first_name`, `email`, `password`) VALUES (:last_name, :first_name, :email, :password)");
        $query->bindValue(':last_name', $professional->getLastName(), PDO::PARAM_STR);
        $query->bindValue(':first_name', $professional->getFirstName(), PDO::PARAM_STR);
        $query->bindValue(':email', $professional->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':password', $professional->getPassword(), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $professional->setID($this->db->lastInsertId());
    }

    public function update(Professional $professional) {
        $query = $this->db->prepare("UPDATE `professional` SET `last_name`=:last_name,`first_name`=:first_name,`email`=:email,`password`=:password,`saved_students`=:saved_students WHERE `id` = :id");
        $query->bindValue(':last_name', $professional->getLastName(), PDO::PARAM_STR);
        $query->bindValue(':first_name', $professional->getFirstName(), PDO::PARAM_STR);
        $query->bindValue(':email', $professional->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':password', $professional->getPassword(), PDO::PARAM_STR);
        $query->bindValue(':saved_students', $professional->getSavedStudents(), PDO::PARAM_STR);
        $query->bindValue(':id', $professional->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    public function remove(Professional $professional) {
        $query = $this->db->prepare("DELETE FROM `professional` WHERE `id` = :id");
        $query->bindValue(':id', $professional->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");
    }

    private static function giveDataToProfessional(array $data, Professional $professional) {
        $professional->setLastName($data["last_name"]);
        $professional->setFirstName($data["first_name"]);
        $professional->setEmail($data["email"]);
        $professional->setHashedPassword($data["password"]);
    }

    private static function createProfessionalFromData(array $data) : Professional {
        $professional = new Professional($data["id"]);
        self::giveDataToProfessional($data, $professional);
        return $professional;
    }
}