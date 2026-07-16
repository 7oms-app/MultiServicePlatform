<?php

function logAnalytics($db,$user,$event,$details=""){

    $stmt=$db->prepare("
        INSERT INTO analytics_events
        (
            user_id,
            event_type,
            details
        )
        VALUES(?,?,?)
    ");

    $stmt->execute([
        $user,
        $event,
        $details
    ]);

}

?>
