<?php

    require_once './database.php';

    class crud extends database {

        public function __construct() {
            parent::__construct(); // aka super();
        }

        public function getData($query) {
            $result = $this->connection->query($query);
            if($result == false) {
                return false;
            } else {
                $rows = array();
                // fetch_assoc() returns a row of data at a time as an associative array
                while($row = $result->fetch_assoc()) {
                    $rows[] = $row;
                }
                return $rows;
            }
        }

        public function execute($query) {
            $result = $this->connection->query($query);
            if($result == false) {
                echo "Error: Cannot execute the command";
                return false;
            } else {
                return true;
            }
        }

        // This function cleans the user input before putting it into the database. It prevents SQL injection attacks.
        public function escape_string($value) {
            return $this->connection->real_escape_string($value);
        }

    }

?>