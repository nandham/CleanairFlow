<?php

namespace App\Modules\Message;

class ErrorMessages
{

    public static function error($var) {
        $msg = '';
        switch ($var) {
            case 'invalidTo':
                $msg = "Invalid TO Id entered, doesn't belong to this store";
                break;
            case 'NotReplenished':
                $msg = "You haven't replenished the TO yet. Please replenish once it is received and try again";
                break;
            case 'ToIdExpired':
                $msg = "This TO was replenished before 24 hours. Complaint can't be raised. Please contact the WH team";
                break;
            case 'ProductIdMismatch':
                $msg = "Entered Product Id doesn't belong to this TO";
                break;
            case 'QtyMismatch':
                $msg = "TO Quantity mentioned is not valid";
                break;
            case 'QtyHigher':
                $msg = "Received quantity is higher than the TO quantity";
                break;
            case 'QtyNotHigher':
                $msg = "Received quantity is not higher than the TO quantity";
                break;
            case 'inactiveTo':
                $msg = "Entered Product Id is invalid or inactive";
                break;
            case 'EnteredQtyNotZero':
                $msg = "TO Quantity mentioned is not valid, it should be 0";
                break;
            case 'ReceivedQtyZero':
                $msg = "Received quantity can't be 0";
                break;
            case 'ToNotExist':
                $msg = "Invalid TO Id entered";
                break;
            case 'ToNotBelongs':
                $msg = "This TO belongs to your store only. Please try to replenish";
                break;
            case 'alreadyReplenished':
                $msg = "The TO is already replenished by the respective store, please verify the TO Id";
                break;
            case 'succesfully':
                $msg = "Complaint Created Successfully";
                break;
            case 'BatchMismatch':
                $msg = "Entered Batch doesn't belong to this TO";
                break;
            case 'ServerError':
                $msg = "Invalid Server Response";
                break;
            case 'refToValid':
                $msg = "Complaint cannot be raised for Reference TOs";
                break;
            case 'non-inventory':
                $msg = "Given TOID is processed from “Store id %STOREID%”. Kindly reach out to respective Hub / Store team for resolution";
                break;  
            case 'WebOrderTO' :
                $msg = "Reference TO generation is restricted for Web Order TO";
                break; 
            case 'SaleOrderTO' :
                $msg = "Reference TO generation is restricted for Sale Order TO";
                break; 
            case 'InterStateTO' :
                $msg = "Reference TO generation is restricted for Inter – State TO";
                break; 
        }
        return $msg;
    }
}