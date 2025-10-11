

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/calendar.css">
    <link rel="stylesheet" href="/VIEWS/CSS/_navAdmin.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <title>Calendrier</title>
</head>
<body>
    <header>
        <?php $nav = true; ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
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