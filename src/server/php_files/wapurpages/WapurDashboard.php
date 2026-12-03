<?php 

require_once(__DIR__ . "/../../libraries/HtmlElements.php");

// Session data and information
session_start();
if (isset($_SESSION["User_Data"])) {
    extract($_SESSION["User_Data"]);
}

$Avatar_Image = "";
if ($Avatar) {
    $Avatar_Image = "https://cdn.discordapp.com/avatars/$User_Id/$Avatar.jpg";
}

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

$ServerImage = "";
if ($GuildList[$_SESSION["Bot_Settings"][0]] != null) {
    $ServerImage = "https://cdn.discordapp.com/icons/{$GuildList[$_SESSION["Bot_Settings"][0]]['id']}/{$GuildList[$_SESSION["Bot_Settings"][0]]['icon']}.jpg?size=128";
}
?>

<!DOCTYPE html>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>JSS: Wapur Dashboard</title>

        <link rel="stylesheet" href="../../../public/stylesheets/allpages/Topbar.css">
        <link rel="stylesheet" href="../../../public/stylesheets/allpages/Layout.css">
        <link rel="stylesheet" href="../../../public/stylesheets/wapurstyles/WapurDashboard.css">
    </head>

    <body>
        <?php CreateSelectionBar(); ?>
        
        <div class="MainContent">
            <aside class="Sidebar">
                <div>
                    <div class="Sidebar-Header">
                        <h2 class="Sidebar-Title">WAPUR</h2>
                    </div>

                    <div class="ServerDropdown">
                        <button class="ServerDropdown-Current">
                            <img class="Avatar-Frame" src="<?php echo $ServerImage ?>"></img>
                            <div>
                                <strong><?php if ($GuildList != []) {echo $GuildList[$_SESSION["Bot_Settings"][0]]["name"];} else {echo "No server";} ?></strong>
                                <small><?php if ($GuildList != []) {echo $GuildList[$_SESSION["Bot_Settings"][0]]["RoleLevel"];} else {echo "No Rank";} ?></small>
                            </div>
                        </button>
                        <div class="ServerDropdown-List">
                            <?php
                                foreach ($GuildList as $Key => $GuildData) {
                                    $ServerImage = "https://cdn.discordapp.com/icons/{$GuildData['id']}/{$GuildData['icon']}.jpg?size=128";
                                    $ServerName = $GuildData["name"];
                                    $UserRank = $GuildData["RoleLevel"];

                                    echo 
                                    "<button class='ServerChangeButton' id=$Key>
                                        <img class='Avatar-Frame' src='$ServerImage'></img>
                                        <div>
                                            <strong>$ServerName</strong>
                                            <small>$UserRank</small>
                                        </div>
                                    
                                    </button>";
                                };
                            ?>
                        </div>
                    </div>
                </div>

                <nav class="Sidebar-Navigation" aria-label="Sidebar menu">
                    <a class="DashboardButton-Active" id="Dashboard">Dashboard</a>
                    <a class="DashboardButton" id="Modules">Modules</a>
                    <a class="DashboardButton" id="Analytics">Analytics</a>
                    <a class="DashboardButton" id="Logs">Logs</a>
                    <a class="DashboardButton" id="Help">Help</a>
                    <a class="DashboardButton" id="Settings">Settings</a>
                </nav>

                <a class="Sidebar-User" href="./Profile.php">
                    <div class="User-Profile-Card">
                        <img class="Avatar-Frame" src="<?php echo $Avatar_Image ?>"></img>
                        <div>
                            <strong><?php if ($Name != null || $Name != "") {echo $Name;} else {echo "Log in";} ?></strong>
                            <small><?php if ($User_Id != null && $User_Id == "969022741053341716") {echo "Developer";} else {echo "Visitor";} ?></small>
                        </div>
                    </div>
                </a>
            </aside>


            <iframe class="PageContent-IFrame" src="./dashboardsubpages/Dashboard.php"></iframe>
        </div>
    </body>

    <script src="../../../public/scripts/WapurSidebar.js"></script>
</html>