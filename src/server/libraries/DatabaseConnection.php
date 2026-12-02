<?php

    // Did it all in one function and closed it instantly
    // This way I don't have to worry about open connections
    // Cheaper but probably very limiting
    public function QueryDatabase($ServerID, $Query): SQLite3Result {
        $DataBase = new SQLITE3("");
        $Result = $DataBase -> query($Query);
        $Returning = null;

        while ($Row = $Result -> fetchArray()) {
            $Returning = $Row;
        }

        $Database -> close();
        return $Returning;
    }

    public function UpdateDatabase($ServerID, $Update) {
        $DataBase = new SQLITE3("");
        $Database -> close();
    }

?>