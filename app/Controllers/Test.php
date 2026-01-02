<?php
namespace app\Controllers;
use CodeIgniter\Controller;

class Test extends Controller
{
    public function index(){
        print_r("hello");
    }
    
    public function login(){
        print_r("login successfully");
    }
}

