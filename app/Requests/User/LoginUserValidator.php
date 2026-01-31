<?php
namespace App\Requests\User;

use App\Requests\BaseRequestFormApi;

class LoginUserValidator extends BaseRequestFormApi{



public function rules():array{
    return [
        'email'=>'required|min:5|email|exists:users,email',
        'password'=>'required|min:5|max:15|',
    ];

}

}