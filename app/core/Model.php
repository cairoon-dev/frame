<?php 

trait Model {
    use Database;

    protected $limit = 5;
    protected $offset = 0;
    protected $order_by = 'ASC';
    protected $order_column = 'id';

    public function findAll() {
        // to get all records
        $query = "SELECT * FROM $this->table LIMIT $this->limit OFFSET $this->offset ";
        return $this->query($query);
    }

    public function where($data, $data_not = []) {
        // to filter data
        $query = "";
        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "SELECT * FROM $this->table WHERE ";
        foreach($keys as $key) {
            $query .= $key . " = :" . $key . " && ";
        }
        foreach($keys_not as $key) {
            $query .= $key . " != :" . $key . " && ";
        }
        $query = trim($query, " && ");
        $query .= " ORDER BY $this->order_column $this->order_by LIMIT $this->limit OFFSET $this->offset";
        $data = array_merge($data, $data_not);
        return $this->query($query, $data);
    }

    public function first($data, $data_not = []) {
        // to get first record
        $query = "";
        $keys = array_keys($data);
        $keys_not = array_keys($data_not);
        $query = "SELECT * FROM $this->table WHERE ";
        foreach($keys as $key) {
            $query .= $key . " = :" . $key . " && ";
        }
        foreach($keys_not as $key) {
            $query .= $key . " != :" . $key . " && ";
        }
        $query = trim($query, " && ");
        $query .= " LIMIT $this->limit OFFSET $this->offset";
        $data = array_merge($data, $data_not);
        $result = $this->query($query, $data);
        if($result) return $result[0];
        return false;
    }

    public function insert($data) {
        // to insert data
        if(!empty($this->allowedColumns)) {
            foreach($data as $key => $value) {
                if(!in_array($key, $this->allowedColumns)) {
                    unset($data[$key]);
                }
            }
        }
        $query = "";
        $keys = array_keys($data);
        $query = "INSERT INTO $this->table (".implode(",", $keys).") VALUES (:".implode(",:", $keys).")";
        $this->query($query, $data);
        return false;
    }


    public function update($id, $data, $id_column = 'id') {
        // to update data
        $query = "";
        $keys = array_keys($data);
        $query = "UPDATE $this->table SET ";
        foreach($keys as $key) {
            $query .= $key . " = :" . $key . " , ";
        }
        $query = trim($query, " , ");
        $query .= " Where $id_column = :$id_column";
        $data[$id_column] = $id;
        $this->query($query, $data);
        return false;

    }

    public function delete($id, $id_column = 'id') {
        // to delete data
        $query = "";
        $data[$id_column] = $id;
        $query = "DELETE FROM $this->table WHERE $id_column = :$id_column";
        $this->query($query, $data);
        return false;
    }


}