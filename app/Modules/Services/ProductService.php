<?php

namespace app\Modules\Services;

use App\Modules\Services\CommonService;

// require_once APPPATH . "../vendor/autoload.php";

class ProductService
{
    protected $jsonarr = [];
    protected $common_service;

    public function __construct()
    {
        $this->common_service = new CommonService();
    }

    // public function login() 
    // {
    //     $hostName = getenv('medplus_login_host_name');
    //     $port = getenv('medplus_login_port_number');
    //     $authenticationURI = getenv('authentication_uri');
    //     $localHostUrl = 'login?service='.getenv('app_url');
    //     $client_url = getenv('client_url');
    //     $base_url_parts = explode('#', $client_url);
    //     $base_url = $base_url_parts[0];
    //     \phpCAS::client(CAS_VERSION_2_0, $hostName, (int)$port, $authenticationURI, $base_url);
    //     $url = 'https://'.$hostName.':'.$port.'/'.$authenticationURI.'/'.$localHostUrl;
    //     \phpCAS::logoutWithRedirectService($url);
    // }

    // public function userDetail($params)
    // {
    //     if ($params["platform"] == "") {
    //         $this->jsonarr["success"] = false;
    //         $this->jsonarr["response"] = "Platform Should not be Empty";
    //     } elseif ($params["role_id"] == "") {
    //         $this->jsonarr["success"] = false;
    //         $this->jsonarr["response"] = "Role Id Should not be Empty";
    //     } elseif ($params["user_id"] == "") {
    //         $this->jsonarr["success"] = false;
    //         $this->jsonarr["response"] = "User Id Should not be Empty";
    //     } else {
    //         $url = getenv('user_details');
    //         // $userId = base64_decode(base64_decode($params['user_id']));
    //         $authenthication_type = getenv('authentication_type');
    //         $salt = getenv('jwt_key');
    //         if ($authenthication_type == 'jwt') 
    //         {
    //             $user_Id = $params['user_id'];
    //             $user = \AUTHORIZATION::validateToken($user_Id);    
    //         }
    //         $userId = explode('|',$user);

    //         $replace = explode('$',$userId[0]);
    //         $url = str_replace('%USERID%', $replace[0], $url);
    //         if(isset($replace[1])) {
    //             $url = str_replace('%TENANTID%', $replace[1], $url);
    //             $url = str_replace('%MODULENAME%', 'warehouse', $url);
    //             $url = str_replace('%REQUIREDMODULES%', 'storeoperation', $url);
    //         }
    //         $response = $this->common_service->mplusCurl($url,$params,'user_details','',1,$params);
    //         if(!$response) {
    //             $getToken = $this->common_service->getMplusToken();
    //             $getToken = base64_encode(base64_encode($getToken));
    //             $params['AccessToken'] = $getToken;
    //             $response = $this->common_service->mplusCurl($url,$params,'user_details','',1,$params);
    //         }
    //         if($response) {
    //             if ($response['STATUS'] == 'SUCCESS') {
    //                 $authenthication_type = getenv('authentication_type');
    //                 $salt = getenv('jwt_key');
    //                 if ($authenthication_type == 'jwt') {
    //                     //JWT Token based
    //                     $token_string = $userId[0] . '|' . $salt;
    //                     $token = \AUTHORIZATION::generateToken($token_string);
    //                     $token_array = array(
    //                         'UserId' => $replace[0],
    //                         'Token' => $token
    //                     );
    //                     $updateToken = $this->checkAndUpdateToken($token_array);
    //                 }
    //                 $getStoreDetails = $this->getStoreDetails($replace[1],$params);
    //                 $data = json_decode($response['DATA'],true);
    //                 $data['StoreDetailsForTenant'] = $terrirtories = [];
    //                 if((isset($data['moduleTeritaries']['storeoperation']) && $data['moduleTeritaries']['storeoperation'] != '') 
    //                 || (isset($data['moduleTeritaries']['warehouse']) && $data['moduleTeritaries']['warehouse'] != '')) {
    //                     $terrirtories['storeId'] = (isset($data['moduleTeritaries']['warehouse']) && $data['moduleTeritaries']['warehouse'] != "") ? $data['moduleTeritaries']['warehouse'] : $data['moduleTeritaries']['storeoperation'];
    //                     $terrirtories['tenantId'] = $replace[1];
    //                 } else {
    //                     $this->jsonarr['success'] = false;
    //                     $this->jsonarr['response'] = "User doesn't have role";
    //                 }
    //                 $tenantIds = json_decode(file_get_contents("php://input"),true);
                    
    //                 if (count($terrirtories) != 0) {
    //                     if($terrirtories['storeId'][0] == "IN") {
    //                         $storeDetails = $getStoreDetails['stores'];
    //                         $data['StoreDetailsForTenant'] = $storeDetails;
    //                     } else {
    //                         $terrirtories['AccessToken'] = $params['AccessToken'];
    //                         $storeDetails = $this->getStores($terrirtories, 2);
    //                         if (count($storeDetails['stores']) > 0) {
    //                         $data['StoreDetailsForTenant'] = $storeDetails['stores'];
    //                         }
    //                     }
    //                 }
    //                 $this->jsonarr['success'] = true;
    //                 $this->jsonarr['response'] = $data;
    //                 $this->jsonarr['RecordsPerPage'] = getenv('no_of_records');
    //             } else {
    //                 $this->jsonarr['success'] = false;
    //                 $this->jsonarr['response'] = $response['MESSAGE'];
    //             }
    //         } else {
    //             $this->jsonarr['success'] = false;
    //             $this->jsonarr['response'] = ErrorMessages::error('ServerError');
    //         }
    //     }
    //     $this->jsonarr['tenantId'] = isset($replace[1]) ? $replace[1] : '';
    //     $this->jsonarr['AccessToken'] = $params['AccessToken'];
    //     $this->jsonarr['Authorization'] = $token;

    //     return $this->jsonarr;
    //  }

     
}
