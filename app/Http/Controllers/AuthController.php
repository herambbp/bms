<?php

namespace App\Http\Controllers;

use App\Application\Auth\DTOs\OtpSendDTO;
use App\Application\Auth\Validators\OtpSendValidator;
use App\Infrastructure\Auth\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected OtpService $otpService;
    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function sendOtp(OtpSendValidator $request): JsonResponse 
    {
        $dto = new OtpSendDTO($request->validated());
        $this->otpService->sendOtp($dto);
        return response()->json([
            'status' => 200,
            'message' => 'OTP Send Successfully'
        ]);
    }
}
