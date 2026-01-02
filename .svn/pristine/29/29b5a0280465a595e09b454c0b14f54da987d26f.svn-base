<?php

class AUTHORIZATION
{

    public static function validateTimestamp($token)
    {
        $token = self::validateToken($token);
        $explode = explode('|',$token);
        $generate_time = strtotime($explode[2]);
        $expiry_time = strtotime(date('Y-m-d H:i:s'));
        $time_diff = $expiry_time - $generate_time;
        if ($token != false && ($time_diff < (getenv('token_timeout') * 60))) {
            return $token;
        }
        return false;
    }

    public static function validateToken($token)
    {
        return JWT::decode($token, getenv('jwt_key'));
    }

    public static function generateToken($data)
    {
        return JWT::encode($data, getenv('jwt_key'));
    }

}