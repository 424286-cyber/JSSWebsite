<?php

// This isn't settings, it's the module settings when you want to edit a module's information

session_start();



// Leveling Settings Test Case
$LevelingSettings = [["Boolean"], ["Channels", "List"], ["Integer", "Any"], ["Integer", "Any"], ["Integer", [0, "Any"]], ["Channel", "String"]];

// 
$TestBotSettings = [
    // Leveling Settings, [0][0] is the type of settings it is, used to create certain blocks
    // DON'T EDIT [0][0] doing so may cause issues with the website!
    [["Leveling", true], [323423432422342, 23423423409], 9, 39, 4, "3373298472839"]
    ];


?>


<!DOCTYPE html>

<html>
    <head charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="../../../../public/stylesheets/allpages/Topbar.css">
        <link rel="stylesheet" href="../../../../public/stylesheets/allpages/Layout.css">
        <link rel="stylesheet" href="../../../../public/stylesheets/wapurstyles/WapurModules.css">
    </head>

    <body>
        <div class="ModuleSettings-Block">
            <div class="ModuleSettings-Head">
                <h2 class="ModuleName">Unknown Module</h2>
                <button class="ToggleSwitch">
                    <div class="Background-Color"></div>
                    <div class="Switch-Visual"></div>
                </button>
            </div>

            <div class="ModuleSettings-Body">
                <?php

                    // For each table of settings, find this.
                    foreach ($SettingList as $Key => $SettingsData) {
                        if ($SettingsData[0][0] === $_SESSION["Bot_Settings"][1]) {
                            foreach ($Settings as $SettingsKey => $Value) {
                                echo "
                                    <div class='Setting-Editor'>
                                        
                                    </div>
                                ";
                            }
                        }
                    }
                ?>
            </div>
        </div>
    </body>
</html>