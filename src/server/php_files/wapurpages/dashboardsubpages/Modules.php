<?php 
require_once("../../../libraries/DashboardElements.php");
require_once("../../../libraries/DatabaseConnection.php");

session_start();

// List of all user's servers
$Guilds = $_SESSION["User_Data"]["Guilds"] ?? Array();

// List of user's servers they have permissions in
$GuildList = [];
foreach ($Guilds as $Key => $GuildData) {
    $UserPermissions = (int) ($GuildData["permissions"] ?? 0);
    // 0x8 is Admin, 0x20 is Manager
    $HasCorrectPermissions = ($UserPermissions & 0x8) === 0x8 || ($UserPermissions & 0x20) === 0x20;

    if (!empty($GuildData["owner"])) {
        $GuildData["RoleLevel"] = "Owner";
        $GuildList[] = $GuildData;
    } elseif ($HasCorrectPermissions) {
        // Gotta love ternary operators, useful for in-line if statements
        $GuildData["RoleLevel"] = (($UserPermissions & 0x8) === 0x8) ? "Admin" : "Manager";
        $GuildList[] = $GuildData;
    }
};

$DataTable = QueryDatabase($GuildList[$_SESSION["Bot_Settings"][0]]["id"], "SELECT * FROM serverdata")
?>

<!DOCTYPE html>

<html>
    <head charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../../../../public/stylesheets/allpages/Topbar.css">
        <link rel="stylesheet" href="../../../../public/stylesheets/allpages/Layout.css">
        <link rel="stylesheet" href="../../../../public/stylesheets/wapurstyles/WapurDashboard.css">
        <link rel="stylesheet" href="../../../../public/stylesheets/wapurstyles/WapurModules.css">
    </head>

    <body>
        <?php 

            foreach ($DataTable as $DataKey => $Data) {
                if ($DataKey != "generalBotData" and $DataKey != "miscBotData" and $DataKey != "shopData") {
                    CreateNewModuleBlock($ModuleInformation[$DataKey][0], $Data[0], $ModuleInformation[$DataKey][1]);
                }
            }
        ?>
    </body>
</html>