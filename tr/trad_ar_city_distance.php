<?php

class CityDistanceArTranslator
{
	public static function initData()
	{
		$trad = [];

		$trad["city_distance"]["citydistance.single"] = "مسافة بين مدينتين";
		$trad["city_distance"]["citydistance.new"] = "جديد(ة)";
		$trad["city_distance"]["city_distance"] = "مسافات بين المدن";
		$trad["city_distance"]["name_ar"] = "مسمى  بالعربية";
		$trad["city_distance"]["name_en"] = "مسمى  بالانجليزية";
		$trad["city_distance"]["desc_ar"] = "وصف  بالعربية";
		$trad["city_distance"]["desc_en"] = "وصف  بالانجليزية";
		$trad["city_distance"]["city1_id"] = "المدينة الأولى";
		$trad["city_distance"]["city2_id"] = "المدينة الثانية";
		$trad["city_distance"]["distance"] = "المسافة";
		$trad["city_distance"]["distance_unit"] = "كم";
		// steps
		return $trad;
	}

	public static function getInstance()
	{
		if (false) return new CityDistanceEnTranslator();
		return new CityDistance();
	}
}
