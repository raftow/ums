<?php


$file_dir_name = dirname(__FILE__);

// require_once("$file_dir_name/../afw/afw.php");

class CityDistance extends AFWObject
{

    public static $MY_ATABLE_ID = 14032;

    public static $DATABASE        = "";
    public static $MODULE                = "ums";
    public static $TABLE            = "city_distance";
    /**
     * DB_STRUCTURE is the main source of configuration for the class 
     *    it is used in all the modules and methods to know how 
     *    to handle the class attributes
     * @var array|null
     */
    public static $DB_STRUCTURE = null;

    public function __construct()
    {
        parent::__construct("city_distance", "id", "ums");
        UmsCityDistanceAfwStructure::initInstance($this);
    }
    /**
     * @param mixed $id
     * @return CityDistance
     */
    public static function loadById($id)
    {
        $obj = new CityDistance();
        $obj->select_visibilite_horizontale();
        if ($obj->load($id)) {
            return $obj;
        } else return null;
    }

    public static function loadByMainIndex(int $city1_id, int $city2_id, $create_obj_if_not_found = false, $distance = 0)
    {
        if (!$city1_id) throw new AfwRuntimeException("loadByMainIndex : city1_id is mandatory field");
        if (!$city2_id) throw new AfwRuntimeException("loadByMainIndex : city2_id is mandatory field");


        $obj = new CityDistance();
        $obj->select("city1_id", $city1_id);
        $obj->select("city2_id", $city2_id);

        if ($obj->load()) {
            if ($create_obj_if_not_found) {
                $obj->set("distance", $distance);
                $obj->activate();
            }
            return $obj;
        } elseif ($create_obj_if_not_found) {
            $obj->set("city1_id", $city1_id);
            $obj->set("city2_id", $city2_id);
            $obj->set("distance", $distance);

            $obj->insertNew();
            if (!$obj->id) return null; // means beforeInsert rejected insert operation
            $obj->is_new = true;
            return $obj;
        } else return null;
    }





    protected function getOtherLinksArray($mode, $genereLog = false, $step = "all")
    {
        $lang = AfwLanguageHelper::getGlobalLanguage();
        // $objme = AfwSession::getUserConnected();
        // $me = ($objme) ? $objme->id : 0;

        $otherLinksArray = $this->getOtherLinksArrayStandard($mode, $genereLog, $step);
        $my_id = $this->getId();
        $displ = $this->getDisplay($lang);



        // check errors on all steps (by default no for optimization)
        // rafik don't know why this : \//  = false;

        return $otherLinksArray;
    }

    protected function getPublicMethods()
    {

        $pbms = array();

        $color = "green";
        $title_ar = "xxxxxxxxxxxxxxxxxxxx";
        $title_en = "xxxxxxxxxxxxxxxxxxxx";
        $methodName = "mmmmmmmmmmmmmmmmmmmmmmm";
        //$pbms[AfwStringHelper::hzmEncode($methodName)] = 
        array(
            "METHOD" => $methodName,
            "COLOR" => $color,
            "LABEL_AR" => $title_ar,
            "LABEL_EN" => $title_en,
            "ADMIN-ONLY" => true,
            "BF-ID" => "",
            'STEP' => $this->stepOfAttribute("xxyy")
        );



        return $pbms;
    }

    public function fld_CREATION_USER_ID()
    {
        return "id_aut";
    }

    public function fld_CREATION_DATE()
    {
        return "date_aut";
    }

    public function fld_UPDATE_USER_ID()
    {
        return "id_mod";
    }

    public function fld_UPDATE_DATE()
    {
        return "date_mod";
    }

    public function fld_VALIDATION_USER_ID()
    {
        return "id_valid";
    }

    public function fld_VALIDATION_DATE()
    {
        return "date_valid";
    }

    public function fld_VERSION()
    {
        return "version";
    }

    public function fld_ACTIVE()
    {
        return  "avail";
    }



    public function beforeMaj($id, $fields_updated)
    {
        if ($fields_updated["distance"]) {
            $dist = $this->getVal("distance");
            if ($this->getVal("distance_by_road") < 1.1 * $dist) {
                $coef = $this->getVal("distance_by_road") ? 1.1 : 1.3;
                $this->set("distance_by_road", $dist * $coef);
            }
        }
        return true;
    }


    public function beforeDelete($id, $id_replace)
    {
        $server_db_prefix = AfwSession::config("db_prefix", "bisat_");

        if (!$id) {
            $id = $this->getId();
            $simul = true;
        } else {
            $simul = false;
        }

        if ($id) {
            if ($id_replace == 0) {
                // FK part of me - not deletable 


                // FK part of me - deletable 


                // FK not part of me - replaceable 



                // MFK

            } else {
                // FK on me 


                // MFK


            }
            return true;
        }
    }
}



// errors 
