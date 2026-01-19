<?php 
    class DbConnection{
        // data members o members variables
        private $hostname = "localhost";
        private $username = "root";
        private $password = "";
        private $database = "midtermdb";

        // method to connect to database
        public function connect(){
            try{
                $conn = new mysqli(
                    $this->hostname,
                    $this->username,
                    $this->password,
                    $this->database
                );
                return $conn;
            }catch(\Exception $ex){
                echo "error: " . $ex->getMessage(); 
            }
        }
    }
?>