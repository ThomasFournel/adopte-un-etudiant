<?php

namespace Models;

use Exception;
use PDO;

class StudentFilters {
    private string $spe;
    private int $wants_b2;
    private int $wants_alternance;

    public function setSpe(string $spe) {
        if (!in_array($spe, ['dev', 'crea', 'market'])) throw new Exception("La spécialité sélectionnée n'existe pas");
        $this->spe = htmlspecialchars($spe);
    }

    /** True for B2 or False for B1 */
    public function setGrade(bool $isB2) {
        $this->wants_b2 = $isB2;
    }

    /** True for Alternance or False for Stage*/
    public function setWorkType(bool $isAlternance) {
        $this->wants_b2 = $isAlternance;
    }

    public function getSQL(string $start) : array {
        $sql = $start;
        $boundValues = [];
        $addedWhere = false;

        if (isset($this->spe)) {
            $sql .= " WHERE ";
            $addedWhere = true;

            $sql .= "spe = :spe";
            $boundValues["spe"] = ["value" => $this->spe, "type" => PDO::PARAM_STR];
        }

        if (isset($this->wants_b2)) {
            if ($addedWhere) {$sql .= " AND ";}
            else {$sql .= " WHERE "; $addedWhere = true;}

            $sql .= "grade = :grade";
            $boundValues["grade"] = ["value" => $this->wants_b2 ? 1 : 0, "type" => PDO::PARAM_INT];
        }

        if (isset($this->work_type)) {
            if ($addedWhere) {$sql .= " AND ";}
            else {$sql .= " WHERE "; $addedWhere = true;}

            if ($this->work_type == 0) {
                $sql .= "wants_stage = :wants_stage";
                $boundValues["wants_stage"] = ["value" => true, "type" => PDO::PARAM_BOOL];
            } else {
                $sql .= "wants_alternance = :wants_alternance";
                $boundValues["wants_alternance"] = ["value" => true, "type" => PDO::PARAM_BOOL];
            }
        }

        return ["sql" => $sql, "boundValues" => $boundValues];
    }
}