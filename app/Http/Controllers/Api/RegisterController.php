<?php
namespace App\Http\Controllers\Api;

use App\Requests\User\CreateUserValidator;
use App\Requests\User\LoginUserValidator;
use App\services\UserServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;



class RegisterController extends BaseController {

   public $userService;

   public function __construct(UserServices $userService)
   {
    $this->userService = $userService;
   }


    public function register(CreateUserValidator $createUserValidator){
        if(!$createUserValidator->isStatus()){
            return response()->json($createUserValidator->getErrors() , 406);
        }
        $user = $this->userService->createUser($createUserValidator->request()->all());
        $message["user"]=$user;
        $message["token"] = $user->createToken("MyApp")->plainTextToken;

        return $this->sendResponse($message);
    }

    public function login(LoginUserValidator $userValidator){
        if(!$userValidator->isStatus()){
              return response()->json($userValidator->getErrors(),406);
        }
         $request =$userValidator->request();
        if(Auth::attempt(['email'=>$request->email , 'password'=>$request->password])){
            $user = Auth::user();   
            $success['token'] = $user->createToken('MyApp')->plainTextToken;
            $success['user']=$user;
            return $this->sendResponse($success);
        }else{
            return $this->sendError("Unauthorised",401);
        }
    }

    public function profile(){
         // method 1
        // $user = $request->user(); //===> use Illuminate\Http\Request As Name;
        // method 2
        $user = Auth::user();

        return $this->sendResponse($user);

    }


    /* logout current device */

    public function logout(Request $request){
        if($request->user()->currentAccessToken()){
            $request->user()->currentAccessToken()->delete();

            return $this->sendResponse(['message'=>'logout successfully'],200);
        }else{
            $this->sendError("something went wrong.",401);
        }
    }


    /* logout from all devices */
    public function forceLogout(Request $request){

       if($request->user()->currentAccessToken()){
           $request->user()->tokens()->delete();
       
            return $this->sendResponse(['message'=>'You have been logged out successfully.'],200);
        }else{
            $this->sendError("something went wrong.",401);
        }

    }


}