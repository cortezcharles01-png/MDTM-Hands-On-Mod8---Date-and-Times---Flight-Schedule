<?php include 'includes/header.php'; ?>

<main>

<?php
$flights = [

    // DOMESTIC FLIGHTS
    [
        "flightNo" => "PR 2831",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "CEB",
        "city" => "Cebu",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Manila",
        "departure" => "2026-01-22 07:30",
        "duration" => 85,
        "image" => "cebu.jpg"
    ],
    [
        "flightNo" => "5J 603",
        "airline" => "Cebu Pacific",
        "from" => "CRK",
        "to" => "PPS",
        "city" => "Puerto Princesa",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Manila",
        "departure" => "2026-01-22 10:10",
        "duration" => 95,
        "image" => "puerto.jpg"
    ],
    [
        "flightNo" => "Z2 411",
        "airline" => "AirAsia",
        "from" => "MNL",
        "to" => "ILO",
        "city" => "Iloilo",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Manila",
        "departure" => "2026-01-22 12:00",
        "duration" => 80,
        "image" => "iloilo.jpg"
    ],
    [
        "flightNo" => "PR 512",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "DVO",
        "city" => "Davao",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Manila",
        "departure" => "2026-01-22 14:20",
        "duration" => 110,
        "image" => "davao.jpg"
    ],
    [
        "flightNo" => "5J 222",
        "airline" => "Cebu Pacific",
        "from" => "MNL",
        "to" => "BCD",
        "city" => "Bacolod",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Manila",
        "departure" => "2026-01-22 16:45",
        "duration" => 75,
        "image" => "bacolod.jpg"
    ],

    // INTERNATIONAL FLIGHTS
    [
        "flightNo" => "PR 701",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "NRT",
        "city" => "Tokyo",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Tokyo",
        "departure" => "2026-01-22 06:00",
        "duration" => 270,
        "image" => "japan.jpg"
    ],
    [
        "flightNo" => "SQ 905",
        "airline" => "Singapore Airlines",
        "from" => "MNL",
        "to" => "SIN",
        "city" => "Singapore",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Singapore",
        "departure" => "2026-01-22 09:30",
        "duration" => 240,
        "image" => "singapore.jpg"
    ],
    [
        "flightNo" => "QF 020",
        "airline" => "Qantas",
        "from" => "MNL",
        "to" => "SYD",
        "city" => "Sydney",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Australia/Sydney",
        "departure" => "2026-01-22 19:00",
        "duration" => 480,
        "image" => "aus.jpg"
    ],
    [
        "flightNo" => "JL 078",
        "airline" => "Japan Airlines",
        "from" => "MNL",
        "to" => "HND",
        "city" => "Osaka",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Tokyo",
        "departure" => "2026-01-22 13:40",
        "duration" => 260,
        "image" => "osaka.jpg"
    ],
    [
        "flightNo" => "TR 391",
        "airline" => "Scoot",
        "from" => "MNL",
        "to" => "SIN",
        "city" => "Singapore",
        "tz_from" => "Asia/Manila",
        "tz_to" => "Asia/Singapore",
        "departure" => "2026-01-22 17:15",
        "duration" => 235,
        "image" => "singapore.jpg"
    ]
];
?>

<section class="grid">

<?php foreach ($flights as $flight): ?>

<?php
$dep = new DateTime($flight["departure"], new DateTimeZone($flight["tz_from"]));

$arrival = clone $dep;
$arrival->modify("+" . $flight["duration"] . " minutes");
$arrival->setTimezone(new DateTimeZone($flight["tz_to"]));

$diff = $dep->diff($arrival);
?>

<div class="flight-card">

    <div class="card-image">
        <img src="img/<?php echo $flight['image']; ?>">
    </div>

    <div class="card-body">
        <p class="route"><?php echo $flight["from"]; ?> → <?php echo $flight["to"]; ?></p>

        <h3><?php echo $flight["city"]; ?> (<?php echo $flight["to"]; ?>)</h3>

        <p class="airline">
            <?php echo $flight["airline"]; ?> • Flight <?php echo $flight["flightNo"]; ?>
        </p>

        <div class="time-grid">
            <div class="time-box">
                <small>Departure (<?php echo $flight["tz_from"]; ?>)</small>
                <strong><?php echo $dep->format("M d, Y h:i A"); ?></strong>
            </div>

            <div class="time-box">
                <small>Arrival (<?php echo $flight["tz_to"]; ?>)</small>
                <strong><?php echo $arrival->format("M d, Y h:i A"); ?></strong>
            </div>
        </div>

        <div class="card-footer">
            <span>Duration: <?php echo $diff->h; ?>h <?php echo $diff->i; ?>m</span>
        </div>
    </div>

</div>

<?php endforeach; ?>

</section>

<section class="timezones">
    <h2>Other Timezones</h2>
    <?php
    $zones = ["Europe/London", "America/New_York", "Asia/Dubai"];
    foreach ($zones as $zone) {
        $t = new DateTime("now", new DateTimeZone($zone));
        echo "<p><strong>$zone:</strong> ".$t->format("h:i A")."</p>";
    }
    ?>
</section>

</main>

<?php include 'includes/footer.php'; ?>
