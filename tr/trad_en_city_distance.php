<?php

class CityDistanceEnTranslator{
    public static function initData()
    {
        $trad = [];

		$trad["city_distance"]["citydistance.single"] = "distance between cities";
		$trad["city_distance"]["citydistance.new"] = "new";
		$trad["city_distance"]["city_distance"] = "distances between cities";
		$trad["city_distance"]["name_ar"] = "Arabic City distance name";
		$trad["city_distance"]["name_en"] = "English City distance name";
		$trad["city_distance"]["desc_ar"] = "Arabic City distance description";
		$trad["city_distance"]["desc_en"] = "English City distance description";
		$trad["city_distance"]["city1_id"] = "First city";
		$trad["city_distance"]["city_id"] = "Second city";
        // steps
        return $trad;
    }

    public static function getInstance()
	{
        if(false) return new CityDistanceArTranslator();
		return new CityDistance();
	}
}