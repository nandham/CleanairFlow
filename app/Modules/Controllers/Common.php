<?php
namespace App\Modules\Controllers;

use CodeIgniter\Controller;
use App\Modules\Services\CommonService;


class Common extends Controller 
{
  protected $jsonarr;
  protected $common_service;

  public function __construct()
  {
    $this->common_service = new CommonService();
  }

  
}