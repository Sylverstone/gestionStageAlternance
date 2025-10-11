<?php
    require_once "./Utils/calendar.php";
    require_once "./Utils/calendar.php";

    $calendar = new Calendar();
    if(!isset($_SESSION["calendar"]))
        $_SESSION["calendar"] = $calendar;
    if(isset($_SESSION["calendar"]))
        $calendar = $_SESSION["calendar"];

    $calendar->add_event("", "2025-10-11", 1, ETypePresentation::Internship, "Moi", "Sulvio", "B67","16h27");
    $calendar->add_event("", "2025-10-11", 1, ETypePresentation::English, "Moi", "Sulvio", "B67","16h27");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/calendar.css">
    <title>Calendrier</title>
</head>
<body>
    <section id="calendar-container">
        <?=$calendar?>
    </section>    
</body>
<script>
    const buttonD = document.getElementById("decreaseMonth");
    const buttonI = document.getElementById("increaseMonth");

    async function decreaseMonth()
    {
        const res = await fetch("?action=decreaseMonth");
        const html = await res.text();
        document.getElementById("calendar-container").innerHTML = html;
    }

    async function actualiseCalendar()
    {
        const res = await fetch("?action=actualiseCalendar");
        const html = await res.text();
        document.getElementById("calendar-container").innerHTML = html;
    }

    async function increaseMonth()
    {
        const res = await fetch("?action=increaseMonth");
        const html = await res.text();
        document.getElementById("calendar-container").innerHTML = html;
    }

</script>
</html>