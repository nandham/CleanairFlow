<?php

namespace App\Modules\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function insertData($table, $data)
    {
        $this->db->transBegin();
        $table = $this->db->table($table);//print_r($data);exit;
        $table->insert($data);
        $id = $this->db->insertId();
        $this->db->transCommit();
        $this->db->close();
        if ($id) {
            // log_message('error',$this->db->getLastQuery());
            // $this->queryLog($this->db->getLastQuery());
            return $id;
        } else {
            return false;
        }
    }

    public function updateData($table, $data, $condition)
    {
        $this->db->transBegin();
        $table = $this->db->table($table);
        $table->set($data);
        $table->where($condition);
        $result = $table->update();
        $this->db->transCommit();

        if ($result) {
            // $this->queryLog($this->db->getLastQuery());
            // log_message('error',$this->db->getLastQuery());
            return $result;
        } else {
            return false;
        }
    }

    public function deleteData($tablename, $condition)
    {
        $this->db->transBegin();
        $builder = $this->db->table($tablename);
        $builder->delete($condition);
        $this->db->transCommit();
        $this->db->close();
        return true;
    }

    public function bulkInsert($tableName, $insertdata)
    {
        $this->db->transBegin();
        $builder = $this->db->table($tableName);
        $builder->insertBatch($insertdata);
        $this->db->transCommit();
        $this->db->close();
        return true;
    }

    public function updateBatchMultiple($tableName, $data, $key)
    {
        $this->db->transBegin();
        $builder = $this->db->table($tableName);
        $builder->updateBatch($data, $key);
        $this->db->transCommit();
        $this->db->close();
        return true;
    }

    public function queryLog($query) 
    {
        log_message('error',$query);
    }


}
