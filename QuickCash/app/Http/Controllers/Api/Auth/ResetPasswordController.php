<?php
namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\ErrorResource;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email'       => 'required|email|exists:users,email',
                'reset_token' => 'required|string',
                'password'    => 'required|string|min:8|confirmed',
            ]);

            $resetCode = PasswordResetCode::where('email', $request->email)
                ->where('token', $request->reset_token)
                ->firstOrFail();

            $user           = User::where('email', $request->email)->firstOrFail();
            $user->password = Hash::make($request->password);
            $user->save();

            $resetCode->delete();

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return new ErrorResource([
                'message'    => 'Validation failed',
                'errors'     => $e->errors(),
                'statusCode' => 422,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return new ErrorResource([
                'message'    => 'Invalid reset token or email',
                'statusCode' => 404,
            ]);
        } catch (\Exception $e) {
            return new ErrorResource([
                'message'    => 'Password reset failed',
                'code'       => 'reset_failed',
                'statusCode' => 500,
            ]);
        }
    }
}
