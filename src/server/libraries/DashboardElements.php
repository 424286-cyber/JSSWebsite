<?php

    $ModuleInformation = [
        "shopData" => ["Shop", "Allows you to edit the shop prices and items, REQUIRES ECONOMY."],
        "codeData" => ["Codes", "Codes allow you to let users gain something or nothing by inputting a code."],
        "ticketData" => ["Tickets", "The ticket system is a way for users to open tickets and send information cleanly."],
        "afkData" => ["AFK", "The AFK system is a way for users to mark themselves as away from their computer."],
        "economySettings" => ["Economy", "The server's economy, allows users to earn and use money in the shop."],
        "levelSettings" => ["Leveling", "A leveling system, users gain EXP per message and levels could have rewards."],
        "autoThreadSettings" => ["Auto Threads", "Automatically create threads in certain channels when a message is sent."],
        "loggingSettings" => ["Logging", "Logs information in the server such as message, members, channels, etc."],
        "autoReplySettings" => ["Auto Replies", "Automatically reply to messages with specific keywords."]
    ];


    function CreateNewModuleBlock($Name, $IsEnabled, $Description) {
        if (!$Name) {
            $Name = "Unknown Module";
        }

        if (!$Description) {
            $Description = "
            The description for this module wasn't found

            Please reload the page or report this issue.";
        }

        if (!$IsEnabled) {
            $IsEnabled = "ModuleBlock-Inactive";
        } else {
            $IsEnabled = "ModuleBlock-Active";
        }


        echo "
            <div class=\"$IsEnabled\"id=\"$Name\">
                <div class=\"PrimarySection\">
                    <h2 class=\"ModuleName\">$Name</h2>
                    <button class=\"ToggleSwitch\">
                        <div class=\"Background-Color\"></div>
                        <div class=\"Switch-Visual\"></div>
                    </button>
                </div>

                <p class=\"SecondarySection\">
                   $Description
                </p>

                <div class=\"TertiarySection\">
                    <button class=\"EditButton\">Edit Module</button>
                    <small class=\"Last updated\">N/A</small>
                    <small class=\"Added Date\">N/A</small>
                </div>
            </div> 
        ";
    }


?>