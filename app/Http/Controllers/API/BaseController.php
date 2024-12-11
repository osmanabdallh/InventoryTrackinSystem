<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller as Controller ;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class BaseController extends Controller
{
    public function sendResponse($result,$message){
        $response=[

            'success'=> true,
            'data'=> $result,
            'message'=>$message

        ];
        return response()->json( $response,200);
        
    }
    public function sendError($error,$errorMessage=[],$code=404){
        $response=[

            'success'=> false,
            'data'=> $error,
        ];
        if (!empty($errorMessage)) {
            $response['data']=$errorMessage;
        }
        return response()->json( $response,$code);
        
    }
  
}
