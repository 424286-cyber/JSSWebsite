<?php

    function CreateNewModuleBlock($Name, $IsEnabled, $Description) {
        if (!$Name) {
            $Name = "Unknown Module"
        }

        if (!$Description) {
            $Description = "
            The description for this module wasn't found

            Please reload the page or report this issue."
        }


        echo "
            <div class=\"ModuleBlock-Active\"id=\"$Name\">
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