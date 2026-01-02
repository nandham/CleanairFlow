<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Services\CommonService;


class FiltersAuth implements FilterInterface
{
    protected $jsonarr = [];
    protected $common_service;
    protected $benchmark;

    public function __construct()
    {
        $this->common_service = new CommonService();
        $this->benchmark = \Config\Services::timer();

    }
       
    public function before(RequestInterface $request, $arguments = null)
    {
        $current_uri_path = "/{$request->uri->getPath()}";//print_r($current_uri_path);exit;
        $this->benchmark->start($current_uri_path);
        // $environment = '';
        // $environment = getenv('development_environment');
        // if($environment != 'production'){
        //     $uri = $current_uri_path;
        //     $output = null;
        //     $datetime = date('Y-m-d H:i:s');
        //     $output .= "\n-- =====[datetime:: {$datetime}]=====\n";
        //     $output .= "\n-- URI: " . $uri . "\n";
        //     $var_log_directory = getenv('logpath').'/SqlLogs';
        //     if (!is_dir($var_log_directory)) {
        //         mkdir($var_log_directory, 0775);
        //     }
        //     $log_file_path = $var_log_directory . '/SqlQuery-' . date('Y-m-d') . '.log';
        //     file_put_contents($log_file_path, $output . "\n" , FILE_APPEND);
        // }
        // $headers = getallheaders();
        // $params = json_decode(file_get_contents("php://input"), true);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $currentURIPath = "/{$request->uri->getPath()}";
        $body = $response->getBody();
        $this->jsonarr = json_decode($body, true);
        $this->benchmark->stop($currentURIPath); 
        $this->jsonarr["process_time"] = substr(timer()->getElapsedTime($currentURIPath), 0, 7);
        $this->common_service->printJson($this->jsonarr);
        exit();
    }
}