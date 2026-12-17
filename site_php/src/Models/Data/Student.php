<?php

namespace Models\Data;

use Exception;
use PDO;

class Student extends Account {
    private string $profile_picture = "";
    private bool $wants_stage;
    private bool $wants_alternance;
    private string $spe;
    private bool $isB2;

    public function getProfilePicture() : string {return $this->profile_picture;}
    public function wantsStage() : bool {return $this->wants_stage;}
    public function wantsAlternance() : bool {return $this->wants_alternance;}
    public function getSpe() : string {return $this->spe ?? "";}
    public function getGrade() : string {return $this->isB2 ? "B2" : "B1";}

    public function setProfilePicture($profile_picture = "") {
        if (strlen($profile_picture) > 32) throw new Exception("Erreur de sauvegarde de votre photo de profile");
        $this->profile_picture = $profile_picture;
    }

    public function setWantsStage($wants_stage) {$this->wants_stage = $wants_stage;}
    public function setWantsAlternance($wants_alternance) {$this->wants_alternance = $wants_alternance;}

    public function setSpe($spe = "") {
        if ($spe == "") throw new Exception("Vous devez avoir une spécialité");
        if (!in_array($spe, ['dev', 'crea', 'market'])) throw new Exception("Erreur de sauvegarde de votre spécialité");
        $this->spe = htmlspecialchars($spe);
    }

    public function setGrade($isB2) {$this->isB2 = $isB2;}

    public function __construct(int $id = 0) {
        $this->setID($id);
    }
}