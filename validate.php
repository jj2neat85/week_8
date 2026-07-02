<?php

    class validate {

        // Check if fields are empty in a form submission.
        public function checkEmpty($data, $fields) {
            $msg = null;
            foreach($fields as $value) {
                if(empty($data[$value])) {
                    $msg .= "<p>$value field empty</p>";
                }
            }
            return $msg;
        }

        // Check to see if the provided age is a number using pregmatch (regex matching).
        public function validAge($age) {
            if(preg_match("/^[0-9]+$/", $age)) {
                return true;
            } else {
                return false;
            }
        }

        // Check to see if the provided email is valid
        public function validEmail($email) {

            // filter_var() is a built in PHP function to sanitize or validate data
            // FILTER_VALIDATE_EMAIL is a built in PHP constant (a type of global flag)
            if(filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return true;
            } else {
                return false;
            }

        }

    }

?>