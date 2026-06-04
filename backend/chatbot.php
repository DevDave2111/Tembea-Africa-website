<?php

header("Content-Type: application/json");


$userMessage = $_POST['message'];


/* SIMPLE AI RESPONSES */

$responses = [

    "hello" => "Hello 👋 Welcome to Tembea Africa.",
    
    "diani" => "Diani Beach is perfect for luxury beach vacations.",
    
    "zanzibar" => "Zanzibar offers beaches, culture and island adventures.",
    
    "mt kenya" => "Mt Kenya is ideal for hiking and alpine expeditions.",
    
    "samburu" => "Samburu is famous for wildlife safaris and unique landscapes."

];


/* DEFAULT RESPONSE */

$reply = "Please ask about destinations, tours or travel recommendations.";


/* CHECK KEYWORDS */

foreach($responses as $key => $value){

    if(stripos($userMessage, $key) !== false){

        $reply = $value;
    }

}


/* RETURN RESPONSE */

echo json_encode([
    "reply" => $reply
]);

?>