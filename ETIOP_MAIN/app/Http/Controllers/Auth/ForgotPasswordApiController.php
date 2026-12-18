<?php 
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\ResetPasswordLink;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use Symfony\Component\Mime\Part\TextPart;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ForgotPasswordApiController extends Controller
{
    public function sendResetLinkEmail(Request $request)
{
    // Retrieve the user
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['error' => 'User not found.'], 404);
    }

    // Generate a unique reset token
    $token = bin2hex(random_bytes(32));

    // Store the reset token in the user's record
    $user->update([
        'reset_token' => $token,
        'reset_token_expiry' => Carbon::now()->addHours(1), // Token valid for 1 hour
    ]);

    // Construct the reset link
    $resetLink = url('/reset-password-form/' . $token);

 
    Mail::to($user->email)->send(new ResetPasswordLink($resetLink));

    return response()->json(['message' => 'Password reset link sent successfully.','resetLink'=>$resetLink], 200);
}





    public function ResetPasswordForm($token)
    {
        // Check if the token exists and is valid
        $user = User::where('reset_token', $token)
                    ->where('reset_token_expiry', '>', Carbon::now())
                    ->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid or expired token.'], 400);
        }

        return view('reset-password', ['token' => $token, 'email' => $user->email]);
    }

    public function updatePassword(Request $request)
    {
       
        // Validate the request
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        // Find the user by token and email
        $user = User::where('email', $request->email)
                    ->where('reset_token', $request->token)
                    ->where('reset_token_expiry', '>', Carbon::now())
                    ->first();
                    

        if (!$user) {
            return response()->json(['error' => 'Invalid or expired token.'], 400);
        }
 
        // Update the user's password
        $user->update([
            'password' => Hash::make($request->password),
            'reset_token' => null,
            'reset_token_expiry' => null,
            'password_word'=>$request->password
        ]);

        return response()->json(['message' => 'Password reset successfully.'], 200);
    }
}
