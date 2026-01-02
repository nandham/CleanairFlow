<?php

namespace app\Modules\Services;

use App\Modules\Models\AuthModel;
use App\Modules\Services\CommonService;

require_once APPPATH . "../vendor/autoload.php";

class AuthService
{
    protected $jsonarr = [];
    protected $auth_model;
    protected $common_service;
    

    public function __construct()
    {
        $this->auth_model = new AuthModel();
        $this->common_service = new CommonService();
    }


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

    public function createVisiterDetails($params)
    {
        if ($params["platform"] == "") {
            $this->jsonarr["success"] = false;
            $this->jsonarr["response"] = "Platform Should not be Empty";
        } elseif ($params["customer_name"] == "") {
            $this->jsonarr["success"] = false;
            $this->jsonarr["response"] = "Customer Name Should not be Empty";
        } elseif ($params["customer_mobile"] == "") {
            $this->jsonarr["success"] = false;
            $this->jsonarr["response"] = "Customer Mobile Should not be Empty";
        } elseif ($params["customer_email"] == "") {
            $this->jsonarr["success"] = false;
            $this->jsonarr["response"] = "Customer Email Should not be Empty";
        } else {
            $products = implode(', ',$params["product_details"]);
            // $insert_customer = array(
            //     'CustomerName' => $params["customer_name"],
            //     'CustomerMobile' => $params["customer_mobile"],
            //     'CustomerEmail' => $params["customer_email"],
            //     'Status' => 'A',
            //     'CreatedBy' => $params["user_id"],
            //     'CreatedDate' => date('Y-m-d H:i:s')
            // );

            // $customer_id = $this->common_service->insertData('tbl_customer_detail',$insert_customer);
        
            $email = \Config\Services::email();

            $emailId = 'nandhuuu93@gmail.com';
            // $emailId = getenv('receiver_email');

            $email->setFrom($params['customer_email'],$params["customer_name"]);

              // Build product list HTML
            $productListHTML = "<ul>";
            foreach ($params["product_details"] as $key => $product) {
                $productListHTML .= "<li>" . htmlspecialchars($product) . "</li>";
            }
            $productListHTML .= "</ul>";

            $message = <<<EMAIL
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Product Enquiry</title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .email-container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; background-color: #f9f9f9; }
                    .email-footer { margin-top: 20px; font-size: 0.9em; color: #555; }
                </style>
            </head>
            <body>
                <div class="email-container">
                    <p>Dear Cleanairflowsystems Team,</p>
                    <p>
                        I am {$params["customer_name"]} from Chennai, Tamil Nadu, and I would like to enquire about the following products:
                    </p>

                    {$productListHTML}

                    <p>
                        I kindly request you to share the product details, pricing, and availability at the earliest.
                    </p>
                    <p>
                        Looking forward to your response.
                    </p>
                    <p class="email-footer">
                        Thanks & Regards,<br>
                        {$params["customer_name"]}<br>
                        Mobile: {$params["customer_mobile"]}
                    </p>
                </div>
            </body>
            </html>
            EMAIL;

            $subject = "Enquiry for Products – {$products}";
            $email->setTo($emailId);
            $email->setSubject($subject);
            $email->setMessage($message);

            if ($email->send()) {
                // $update_data = array('SendMail' => 1);
                // $update_condition = array('CustomerId' => $customer_id);
                // $this->common_service->updateData('tbl_customer_detail',$update_data,$update_condition);
                $this->jsonarr["success"] = true;
                $this->jsonarr["response"] = "Email sent successfully!";
            } else {
                $this->jsonarr["success"] = false;
                $this->jsonarr["response"] = "Failed to send email";
                // echo $email->printDebugger();exit;
            }
        }
        return $this->jsonarr;
    }
}
