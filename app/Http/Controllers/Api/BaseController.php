<?php

namespace App\Http\Controllers\Api;

class BaseController {

      public function sendResponse($response , $status="Success" , $code=200){

            return response()->json(['data'=>$response,'status'=>$status],$code);

      }

      public function sendError($error,$code =401){

         return response()->json([$error], $code);

      }
}