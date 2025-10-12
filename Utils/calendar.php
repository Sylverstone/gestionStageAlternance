<?php

require_once "./Utils/Status.php";
class Calendar {

    private $active_year, $active_month, $active_day;
    private $events = [];

    public function __construct($date = null) {
        $this->active_year = $date != null ? (int)date('Y', strtotime($date)) : (int)date('Y');
        $this->active_month = $date != null ? (int)date('m', strtotime($date)) : (int)date('m');
        $this->active_day = $date != null ? (int)date('d', strtotime($date)) : (int)date('d');
    }

    public function resetEvent()
    {
        $this->events = [];
    }

    public function getYear()
    {
        return $this->active_year;
    }

    public function getMonth()
    {
        return $this->active_month;
    }

    public function add_event($txt, $date, $days = 1, ETypePresentation $eType, string $enseignants, string $candidat, string $salle, string $heure) {


        switch ($eType)
        {
            case ETypePresentation::English:
                $color = "blue";
                break;

            case ETypePresentation::Internship:
                $color = "red";
                break;

            default:
                $color = "green";
                break;
        }

        $this->events[] = [
                            "texte" => $txt,"date" =>  $date, "duration" => $days, "color" => $color,
                            "type" => $eType, "enseignants" => $enseignants, "candidat" => $candidat,
                            "salle" => $salle, "heure" => $heure
                        ];
    }

    public function dateFormat()
    {
        return $this->active_year . "-" . $this->active_month . "-" . $this->active_day;
    }

    public function increaseMonth()
    {
        if($this->active_month >= 12)
        {
            $this->active_month = 1;
            $this->active_year++;
        }
        else
            $this->active_month++;

        return $this->__toString();
    }

    public function decreaseMonth()
    {
        if($this->active_month <= 1)
        {
            $this->active_month = 12;
            $this->active_year--;
        }
        else
            $this->active_month--;

        return $this->__toString();
    }

    private function getJour(int $jour)
    {
        $timestamp = mktime(0, 0, 0, $this->active_month, $jour, $this->active_year);
        $jourSemaineAnglais = date("l", $timestamp); // "Sunday", "Monday", etc.

        // Traduction vers le français
        $joursFrancais = [
            "Monday"    => "lundi",
            "Tuesday"   => "mardi",
            "Wednesday" => "mercredi",
            "Thursday"  => "jeudi",
            "Friday"    => "vendredi",
            "Saturday"  => "samedi",
            "Sunday"    => "dimanche"
        ];

        return $joursFrancais[$jourSemaineAnglais];
    }

    public function __toString() {
        $num_days = date('t', strtotime($this->active_day . '-' . $this->active_month . '-' . $this->active_year));
        $num_days_last_month = date('j', strtotime('last day of previous month', strtotime($this->active_day . '-' . $this->active_month . '-' . $this->active_year)));
        $days = [0 => 'Sun', 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat'];
        $daysfr = [0 => "Dimanche", 1 => "Lundi", 2 => "Mardi", 3 => "Mercredi", 4 => "Jeudi", 5 => "Vendredi", 6 => "Samedi"];
        $first_day_of_week = array_search(date('D', strtotime($this->active_year . '-' . $this->active_month . '-1')), $days);
       
        $html = '<div class="calendar">';
        $html .= '<div class="header">';
        $html .= '<div class="month-year">';
        $html .= '<button id="decreaseMonth" onclick="decreaseMonth()"> - </button>';
        $html .= date('F Y', strtotime($this->active_year . '-' . $this->active_month . '-' . $this->active_day));
        $html .= '<button id="increaseMonth" onclick="increaseMonth()"> + </button>';
        $html .= '<button id="actualiseCalendar" onclick="actualiseCalendar()"> Revenir a la date actuelle </button>';
        $html .= '</div>';
        $html .= '</div>';
        
        $html .= '<div class="days">';
        $html .= '<section id="days-container">';
        foreach ($daysfr as $day) {
            $html .= '
                <div class="day_name">
                    ' . $day . '
                </div>
            ';
        }
        $html .= "</section>";
        $html .= "<br/>";
        $html .= "<section id='days_num-container'>";
        for ($i = $first_day_of_week; $i > 0; $i--) {
            $html .= '
                <div class="day_num ignore">
                    ' . ($num_days_last_month-$i+1) . '
                </div>
            ';
        }

        for ($i = 1; $i <= $num_days; $i++) {
            $selected = '';
            if ($i == $this->active_day && $this->active_month === (int)date("m") && $this->active_year === (int)date(format:"Y")) {
                $selected = ' selected';
            }
            $html .= '<div class="day_num' . $selected . '">';
            $html .= '<span>' . $i . " - " . $this->getJour($i) . '</span>';
            foreach ($this->events as $event) {
                for ($d = 0; $d <= ($event["duration"]-1); $d++) {
                    if (date('y-m-d', strtotime($this->active_year . '-' . $this->active_month . '-' . $i . ' -' . $d . ' day')) == date('y-m-d', strtotime($event["date"]))) {
                        $html .= '<div class="event ' . $event["color"] . '">';
                        $type = ETypePresentationToStr($event["type"]);
                        $candidat = $event["candidat"];
                        $html .= <<<HTML
                                <h3>$type</h3>
                                <aside>
                                    <div class="name">
                                        <p class="enseignants-name">Enseignant.s : <br/>{$event["enseignants"]}</p>
                                        <p class="candidat-name">Candidat :<br />{$event["candidat"]}</p>
                                    </div>
                                    <div class="info">
                                        <p class="heure">{$event["heure"]}</p>
                                        <p class="salle">{$event["salle"]}</p>
                                    </div>
                                </aside>
                            HTML;
                        $html .= '</div>';
                    }
                }
            }
            $html .= '</div>';
        }
        for ($i = 1; $i <= (42-$num_days-max($first_day_of_week, 0)); $i++) {
            $html .= '
                <div class="day_num ignore">
                    ' . $i . '
                </div>
            ';
        }
        $html .= "</section>";
        $html .= '</div>';
        $html .= '</div>';
        return $html;
    }

}
