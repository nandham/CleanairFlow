<?php
namespace app\Modules\Controllers;

use CodeIgniter\Controller;
use App\Modules\Services\CommonService;
use App\Modules\Services\AuthService;

class Auth extends Controller
{
  protected $jsonarr;
  protected $common_service;
  protected $auth_service;

  public function __construct()
   {  
      $this->common_service = new CommonService();
      $this->auth_service = new AuthService();
   }

  //   public function userDetail() 
  //   {
  //     $params = json_decode(file_get_contents('php://input'), true);
  //     $this->jsonarr = $this->auth_service->userDetail($params);
  //     $this->common_service->printJson( $this->jsonarr);
  //   }
    
  public function createVisiterDetails()
  { 
    $params = json_decode(file_get_contents("php://input"), true);
    $this->jsonarr = $this->auth_service->createVisiterDetails($params);
    $this->common_service->printJson($this->jsonarr);
  }
    
}

