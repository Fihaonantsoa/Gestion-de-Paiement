<?php
class Controller {
    private static $mois_fr = [
        "January" => "janvier", "February" => "février", "March" => "mars", "April" => "avril",
        "May" => "mai", "June" => "juin", "July" => "juillet", "August" => "août",
        "September" => "septembre", "October" => "octobre", "November" => "novembre", "December" => "décembre"
    ];

    public static function convert_data($date){
        $date_obj = new DateTime($date);
        $date_format = $date_obj->format("d F Y"); 
        $date_format = str_replace(array_keys(self::$mois_fr), array_values(self::$mois_fr), $date_format);
        return $date_format;
    }

}
?>
