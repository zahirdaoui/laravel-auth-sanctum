<?php 


namespace App\services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserServices{


    public function createUser(array $data):User{
        $data['password'] = Hash::make($data['password']);

        return User::create($data);

    }

}