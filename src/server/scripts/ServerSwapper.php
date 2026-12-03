<?php
header("Content-Type: application/json");

session_start();

$JsonSent = file_get_contents("php://input");
$Data = json_decode($JsonSent, true);

if ($_SESSION["User_Data"]["Guilds"][$Data["ServerIndex"]]) {
    $_SESSION["Bot_Settings"][0] = $Data["ServerIndex"];

    echo json_encode([
        "Status" => "Success",
        "Result" => "Reloading"
    ]);
} else {
    http_response_code(400);
    echo json_encode([
        "Status" => "Fail",
        "Result" => "Data not formatted properly"
    ]);
}
?>