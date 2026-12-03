<?php

    // Did it all in one function and closed it instantly
    // This way I don't have to worry about open connections
    // Cheaper but probably very limiting
    function QueryDatabase($ServerID, $Query) {
        $ServerID = basename($ServerID);
        $FileLocation = __DIR__ . "/../../../../DataStores/WapurDiscordBot_Datastore/data_files/ServerDataFiles/{$ServerID}.sqlite";

        if (!file_exists($FileLocation)) {
            die("The given database could not be found at: $FileLocation");
        }

        $DataBase = new SQLite3($FileLocation);

        $Result = $DataBase->query($Query);
        $Returning = $Result -> fetchArray(SQLITE3_ASSOC);

        while ($Row = $Result -> fetchArray(SQLITE3_ASSOC)) {
            foreach ($Row as $key => $value) {
                echo $key, " => ", $value, "<br>";
            }
        }

        $DataBase -> close();
        return $Returning;
    }

    function UpdateDatabase($ServerID, $Update) {
        //$DataBase = new SQLITE3("");
        //$DataBase -> close();
    }

?>