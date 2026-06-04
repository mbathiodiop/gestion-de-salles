<?php
require_once "../connexion.php";

// 🔥 récupérer TOUTES les réservations (admin)
$sql = "SELECT r.*, s.nom AS salle_nom, u.nom AS utilisateur
        FROM reservations r
        LEFT JOIN salles s ON r.salle_id = s.id
        LEFT JOIN utilisateurs u ON r.user_id = u.id";

$reservations = $conx->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$events = [];

foreach ($reservations as $r) {

    if (!empty($r['heure_debut']) && !empty($r['heure_fin'])) {

        // 🎨 couleur selon statut
        $color = "#6c757d"; // gris (par défaut)

        if ($r['statut'] == 'validee') {
            $color = "#28a745"; // vert
        } elseif ($r['statut'] == 'refusee') {
            $color = "#dc3545"; // rouge
        } elseif ($r['statut'] == 'en_attente') {
            $color = "#ffc107"; // jaune
        }

        $events[] = [
            "title" => $r['salle_nom'] . " - " . ($r['utilisateur'] ?? 'Inconnu'),
            "start" => $r['date_reservation'] . "T" . $r['heure_debut'],
            "end"   => $r['date_reservation'] . "T" . $r['heure_fin'],
            "color" => $color,
            "extendedProps" => [
                "salle" => $r['salle_nom'],
                "user" => $r['utilisateur'] ?? 'Inconnu',
                "statut" => $r['statut'],
                "heure" => $r['heure_debut'] . " - " . $r['heure_fin']
            ]
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<style>
#calendar {
    max-width: 1100px;
    margin: 40px auto;
}
.fc-event {
    cursor: pointer;
}
</style>
</head>

<body>

<h2 style="text-align:center;">📊 Calendrier Admin des Réservations</h2>

<div id="calendar"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {

        initialView: 'timeGridWeek',
        locale: 'fr',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        events: <?php echo json_encode($events); ?>,

        eventClick: function(info) {
            let e = info.event.extendedProps;

            alert(
                "📌 Salle : " + e.salle + "\n" +
                "👤 Utilisateur : " + e.user + "\n" +
                "⏰ Heure : " + e.heure + "\n" +
                "📊 Statut : " + e.statut
            );
        }
    });

    calendar.render();
});
</script>

</body>
</html>