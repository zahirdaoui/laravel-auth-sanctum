<?php
namespace App\Requests\User;

use App\Requests\BaseRequestFormApi;

class CreateUserValidator extends BaseRequestFormApi{



public function rules():array{
    return [
        'name'=>'|required|max:50',
        'email'=>'required|min:5|email|unique:users,email',
        'password'=>'required|min:5|max:15|confirmed',
    ];

}

}