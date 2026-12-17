<?php

namespace Models\Database;

use Exception;
use PDO;
use Models\ConnectionPDO;
use Models\Data\Admin;

class AdminDatabase extends ConnectionPDO {
    /** Returns the specific Admin with the given id */
    public function getByID(Admin $admin) {
        $query = $this->db->prepare("SELECT * FROM admin WHERE id = :id");
        $query->bindValue(':id', $admin->getID(), PDO::PARAM_INT);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            self::giveDataToAdmin($data, $admin);
        } else {
            throw new Exception("Administrateur non trouvé");
        }
    }

    /** Returns the specific Admin with the given email */
    public function getByName(Admin $admin) {
        $query = $this->db->prepare("SELECT * FROM admin WHERE name = :name");
        $query->bindValue(':name', $admin->getName(), PDO::PARAM_STR);

        if (!$query->execute()) throw new Exception("Erreur lors de connection à la base de données, veuillez réessayer plus tard");

        $data = $query->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            $admin->setID($data["id"]);
            self::giveDataToAdmin($data, $admin);
        } else {
            throw new Exception("Administrateur non trouvé");
        }
    }

    private static function giveDataToAdmin(array $data, Admin $admin) {
        $admin->setName($data["name"]);
        $admin->setHashedPassword($data["password"]);
    }

}