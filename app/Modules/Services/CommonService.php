<?php

namespace app\Modules\Services;

use App\Modules\Models\CommonModel;


class CommonService
{
    protected $jsonarr;
    protected $common_model;

    public function __construct()
    {
        $this->common_model = new CommonModel();
    }

    public function printJson($jsonarr)
    {
        echo json_encode($jsonarr);
    }

    public function version_get() 
    {
        echo phpinfo();
    }

    public function insertData($table, $data)
    {
        $insert = $this->common_model->insertData($table, $data);
        return $insert;
    }

    public function bulkInsert($table, $data)
    {
        $bulkInsert = $this->common_model->bulkInsert($table, $data);
        return $bulkInsert;
    }

    public function updateBatchMultiple($tableName, $data, $key)
    {
        $updateBatch = $this->common_model->updateBatchMultiple($tableName, $data, $key);
        return $updateBatch;
    }

    public function updateData($tableName,$data,$condition)
    {
        $update = $this->common_model->updateData($tableName, $data,$condition);
        return $update;
    }

}
