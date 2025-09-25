<?php 

trait Database {

    private function connect() {
        $dsn = "mysql:hostname=". DB_HOST . ";dbname=" . DB_NAME;
        $con = new PDO($dsn, DB_USER, DB_PASS);
        return $con;
    }

    public function query($query, $data = []) {
        $con = $this->connect();
        $stmt = $con->prepare($query);
        $check = $stmt->execute($data);
        if($check) {
            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            if(is_array($result) && count($result) > 0) {
                return $result;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


    // Get one row
    public function get_row($query, $data = []) {
        $con = $this->connect();
        $stmt = $con->prepare($query);
        $check = $stmt->execute($data);
        if($check) {
            $result = $stmt->fetchAll(PDO::FETCH_OBJ);
            if(is_array($result) && count($result) > 0) {
                return $result[0];
            } else {
                return false;
            }
        } else {
            return false;
        }
    }


}

