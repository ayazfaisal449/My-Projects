<?php

namespace App\Http\Controllers\APIs\Encryption;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class EncryptDecryptController extends Controller
{
    /**
     * Encrypt api
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function encrypt(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $encrypt_value = Crypt::encrypt($request->value);
            $response = [
                'data' => $encrypt_value,
                'message' => 'Successfully encrypt the value.',
            ];

            Log::info('Successfully encrypt the value', ['Value' => 'Encrypt']);
            return response()->json($response, 200);
        } catch (Exception $e) {
            $response = [
                'message' => 'Unable to get the site visited vehicles list. Please try again later.',
                'errors' => $e->getMessage(),
            ];

            Log::info('Unable to encrypt the value', ['Error' => $e->getMessage()]);
            return response()->json($response, 422);
        }
    }

    /**
     * Decrypt api
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function decrypt(Request $request): \Illuminate\Http\JsonResponse
    {
        try {
            $decrypt_value = Crypt::decrypt($request->value);
            $response = [
                'data' => $decrypt_value,
                'message' => 'Successfully decrypt the value.',
            ];

            Log::info('Successfully decrypt the value', ['Value' => 'Encrypt']);
            return response()->json($response, 200);
        } catch (Exception $e) {
            $response = [
                'message' => 'Unable to get the site visited vehicles list. Please try again later.',
                'errors' => $e->getMessage(),
            ];

            Log::info('Unable to decrypt the value', ['Error' => $e->getMessage()]);
            return response()->json($response, 422);
        }
    }
}
