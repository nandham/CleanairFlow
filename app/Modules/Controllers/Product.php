<?php
namespace app\Modules\Controllers;

use CodeIgniter\Controller;
use App\Modules\Services\CommonService;
use App\Modules\Services\ProductService;

class Product extends Controller
{
  protected $jsonarr;
  protected $common_service;
  protected $product_service;

  public function __construct()
   {
      $this->common_service = new CommonService();
      $this->product_service = new ProductService();
   }

  //  public function index()
  //   {            
  //     $client_url = $this->product_service->validateCasUser();
  //     header('Location: ' . $client_url);
  //   }

  //   public function checkindex()
  //   {
  //       $params = $_REQUEST;
  //       $this->product_service->logoutRequestFromOtherSource($params);
  //   }

    // public function userDetail() 
    // {
    //   $params = json_decode(file_get_contents('php://input'), true);
    //   $this->jsonarr = $this->product_service->userDetail($params);
    //   $this->common_service->printJson( $this->jsonarr);
    // }

}

