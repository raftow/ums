<?php
// ------------------------------------------------------------------------------------
// mysql> alter table ".$server_db_prefix."ums.city change  id_valid id_valid int NULL;
// mysql> alter table ".$server_db_prefix."ums.city change date_valid date_valid datetime NULL;

// for cities without symbol we take same symbol as nearest city 
// في حال عدم وجود مدينتكم في القائمة أدناه نرجو تكرمكم بتعيين المدينة الأقرب، حيث ان الهدف من ذلك هو تحديد فرع الوزارة الذي يخدم هذه المدينة.
// مثال: مدينة الخبر تتبع منطقة الشرقية الفرع الأقرب لها فرع الوزارة بالدمام يتم تعيين مدينة الدمام
// MariaDB [".$server_db_prefix."license]> create table ".$server_db_prefix."ums.tmp_city as select * from ".$server_db_prefix."ums.city;
// MariaDB [".$server_db_prefix."license]> update ".$server_db_prefix."ums.city c set symbol = (select min(symbol) from ".$server_db_prefix."ums.tmp_city c2 where c2.region_id = c.region_id) where symbol is null;
// alter table ".$server_db_prefix."ums.city add unique index ui(lookup_code);
// alter table ".$server_db_prefix."ums.city add moe_code varchar(10);

$file_dir_name = dirname(__FILE__);

// old include of afw.php

class City extends AFWObject
{

        public static $DATABASE                = "";
        public static $MODULE                    = "ums";
        public static $TABLE                        = "";
        public static $DB_STRUCTURE = null;

        public function __construct()
        {
                parent::__construct("city", "id", "ums");
                UmsCityAfwStructure::initInstance($this);
        }
        /*
        public function instanciated($numInstance)
        {
             AfwSession::logHzm("", "city", "city::instanciated[$numInstance]");
             return true;
        }
        */

        public static function loadAll($country_id = 0, $where = "")
        {
                $obj = new City();
                $obj->select("avail", 'Y');
                if ($country_id) $obj->select("country_id", $country_id);
                if ($where) $obj->where($where);

                $objList = $obj->loadMany();

                return $objList;
        }

        public static function loadById($id)
        {
                $obj = new City();
                if ($obj->load($id)) {
                        return $obj;
                } else return null;
        }

        public static function findCity($lookup_code, $city_name, $region_id, $find_only_by_name = false)
        {
                $obj = new City();
                if (!$city_name) throw new AfwRuntimeException("loadByMainIndex : city_name is mandatory field");

                $obj->select("city_name", $city_name);
                if ($obj->load()) {
                        if ($lookup_code) $obj->set("lookup_code", $lookup_code);
                        if ($region_id) $obj->set("region_id", $region_id);
                        $obj->activate();
                        return $obj;
                }

                if ($find_only_by_name) return null;

                if (!$lookup_code) throw new AfwRuntimeException("loadByMainIndex : lookup_code is mandatory field [$lookup_code/$city_name/$region_id]");
                if (!$region_id) throw new AfwRuntimeException("loadByMainIndex : region_id is mandatory field");

                unset($obj);
                $obj = new City();
                $obj->select("lookup_code", $lookup_code);

                if ($obj->load()) {
                        $obj->set("city_name", $city_name);
                        $obj->set("region_id", $region_id);
                        $obj->activate();
                        return $obj;
                } else {
                        $obj->set("lookup_code", $lookup_code);
                        $obj->set("city_name", $city_name);
                        $obj->set("region_id", $region_id);
                        $obj->insert();
                        $obj->is_new = true;
                        return $obj;
                }
        }

        public function fld_CREATION_USER_ID()
        {
                return  "id_aut";
        }

        public function fld_CREATION_DATE()
        {
                return  "date_aut";
        }

        public function fld_UPDATE_USER_ID()
        {
                return  "id_mod";
        }

        public function fld_UPDATE_DATE()
        {
                return  "date_mod";
        }

        public function fld_VALIDATION_USER_ID()
        {
                return  "id_valid";
        }

        public function fld_VALIDATION_DATE()
        {
                return  "date_valid";
        }

        public function fld_VERSION()
        {
                return  "version";
        }

        public function fld_ACTIVE()
        {
                return  "avail";
        }

        public function getMyPicture()
        {
                return "cities/" . $this->getCityCode() . ".png";
        }

        public function getCityCode()
        {
                $symbol = $this->getVal("symbol");
                if ($symbol) return $symbol;
                $moe_code = $this->getVal("moe_code");
                if ($moe_code) return $moe_code;
                $lookup_code = $this->getVal("lookup_code");
                if ($lookup_code) return $lookup_code;

                return $this->id;
        }

        public static function findCityIdFromListOfNames($city_name_arr, $activate_if_found = false)
        {
                $obj = new City();
                $where_arr = [];
                foreach ($city_name_arr as $city_name) {
                        $where_arr[] = "city_name = _utf8'$city_name'";
                        $where_arr[] = "city_name_en = _utf8'$city_name'";
                }

                $where_imploded = "(" . implode(" or ", $where_arr) . ")";
                $obj->where($where_imploded);

                if ($obj->load()) {
                        if ($activate_if_found) $obj->activate();
                        return $obj->id;
                }


                return 0;
        }

        public static function getCityIdFromName($string)
        {
                global $CITY_ARR;
                if (!$CITY_ARR) $CITY_ARR = array();

                if ($CITY_ARR[$string]) {
                        $obj_id = $CITY_ARR[$string];
                        $obj_new = false;
                } else {
                        $obj = City::findCity($lookup_code = null, $string, $region_id = null, $find_only_by_name = true);
                        if (!$obj) $obj_id = 0;
                        else $obj_id = $obj->id;
                        unset($obj);
                }

                if (!$obj_id) {
                        // search for similar arabic words
                        $string_arr = AfwStringHelper::similarArabicWords($string);
                        $obj_id = City::findCityIdFromListOfNames($string_arr);
                } else {
                        $string_arr = [];
                        $string_arr[] = $string;
                }

                if ($obj_id) {
                        $CITY_ARR[$string] = $obj_id;
                }

                return array($obj_id, $string_arr);
        }


        public function beforeDelete($id, $id_replace)
        {
                return true;
        }


        protected function getPublicMethods()
        {
                // $objme = AfwSession::getUserConnected();

                $pbms = array();


                $color = 'orange';
                $title_ar = 'تحديث المسافات بين المدن';
                $methodName = 'updateCitiesDistances';
                $pbms[AfwStringHelper::hzmEncode($methodName)] = array(
                        'METHOD' => $methodName,
                        'COLOR' => $color,
                        'LABEL_AR' => $title_ar,
                        // 'PUBLIC' => true,
                        'ADMIN-ONLY' => true,
                        'BF-ID' => '',
                );

                return $pbms;
        }

        public function updateCitiesDistances($lang = 'ar')
        {
                return self::updateAllCitiesDistances($lang, $this);
        }

        public static function updateAllCitiesDistances($lang = 'ar', $startCity = null)
        {
                $city2List = City::loadAll();
                if (isset($startCity)) {
                        $city1List = [];
                        $city1List[] = $startCity;
                } else $city1List = $city2List;

                $inserted = 0;
                $updated = 0;

                foreach ($city1List as $city1Item) {
                        /**
                         * @var City $city1Item
                         */
                        $lat1 = $city1Item->getVal("latitude");
                        $long1 = $city1Item->getVal("longitude");
                        foreach ($city2List as $city2Item) {
                                if ($city1Item->id != $city2Item->id) {
                                        /**
                                         * @var City $city2Item
                                         */
                                        $lat2 = $city2Item->getVal("latitude");
                                        $long2 = $city2Item->getVal("longitude");
                                        $distanceVolOiseau = AfwGpsHelper::distance($lat1, $long1, $lat2, $long2);
                                        $obj = CityDistance::loadByMainIndex($city1Item->id, $city2Item->id, true, $distanceVolOiseau);
                                        if ($distanceVolOiseau <= 50) $city1Item->addInMfk("k50_city_mfk", [$city2Item->id]);
                                        if ($distanceVolOiseau <= 100) $city1Item->addInMfk("k100_city_mfk", [$city2Item->id]);
                                        if ($distanceVolOiseau <= 150) $city1Item->addInMfk("k150_city_mfk", [$city2Item->id]);
                                        if ($distanceVolOiseau <= 200) $city1Item->addInMfk("k200_city_mfk", [$city2Item->id]);
                                        // if ($city1Item->isChanged()) 
                                        // if ($distanceVolOiseau <= 200) die("rafik dbg updateAllCitiesDistances for distanceVolOiseau=$distanceVolOiseau" . var_export($city1Item, true));
                                        if ($obj->is_new) $inserted++;
                                        else $updated++;
                                }
                        }
                        $city1Item->commit();
                }

                return ["", "inserted : $inserted updated : $updated"];
        }
}
