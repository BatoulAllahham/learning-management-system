<?php

namespace App\Http\Controllers;

use App\Responses\ApiResponse;
use App\Services\CertificateService;
use Illuminate\Http\Request;
use Throwable;

class CertificateController extends Controller
{
    use ApiResponse;
    private $certificateService;

    public function __construct(CertificateService $certificateService){
        $this->certificateService = $certificateService;
    }
    public function certificates()
    {
        $data =[];

        try {
            $data = $this->certificateService->certificates();
            return $this->apiResponse($data['data'], $data['message'],$data['status']);
        }catch (Throwable $throwable){
            return $this->apiResponse(null,$throwable->getMessage(),500);
        }
    }

    public function verifyCertificate(Request $request,$courseID,$userID)
    {
        return $this->certificateService->verifyCertificate($request,$courseID,$userID);
    }
}
