<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Kreait\Firebase\Auth as FirebaseAuth;
use Kreait\Firebase\Auth\SignInResult\SignInResult;
use Kreait\Firebase\Exception\FirebaseException;
use Illuminate\Validation\ValidationException;

use Auth;
use Session;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Twilio\Rest\Client;

class LoginController extends Controller
{
   /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

   use AuthenticatesUsers;

   /**
    * Where to redirect users after login.
    *
    * @var string
    */
   protected $auth;
   protected $redirectTo = RouteServiceProvider::HOME;

   /**
    * Create a new controller instance.
    *
    * @return void
    */
   public function __construct(FirebaseAuth $auth)
   {
      $this->middleware('guest')->except('logout');
      $this->auth = $auth;
   }
   protected function login(Request $request)
   {
      try {
         $signInResult = $this->auth->signInWithEmailAndPassword($request['email'], $request['password']);
         $user = new User($signInResult->data());

         //uid Session
         $loginuid = $signInResult->firebaseUserId();
         Session::put('uid', $loginuid);

         $result = Auth::login($user);
         return redirect($this->redirectPath());
      } catch (FirebaseException $e) {
         throw ValidationException::withMessages([$this->username() => [trans('auth.failed')],]);
      }
   }
   public function username()
   {
      return 'email';
   }
   public function handleCallback(Request $request, $provider)
   {

      $socialTokenId = $request->input('social-login-tokenId', '');
      try {
         $verifiedIdToken = $this->auth->verifyIdToken($socialTokenId);
         $user = new User();
         $user->displayName = $verifiedIdToken->getClaim('name');
         $user->email = $verifiedIdToken->getClaim('email');
         $user->localId = $verifiedIdToken->getClaim('user_id');
         Auth::login($user);
         return redirect($this->redirectPath());
      } catch (\InvalidArgumentException $e) {
         return redirect()->route('login');
      } catch (InvalidToken $e) {
         return redirect()->route('login');
      }
   }

   public function sendOtp(Request $request)
   {
      $phone = $request->phone;
      if (!$phone) {
         return response()->json(['status' => 'error', 'data' => [], 'message' => 'Phone number is required!']);
      }
      $user = User::where('phone', $phone)->first();
      $otp = rand(1000, 9999);
      $isTestPhone = false;
      if (config('app.test_phone') && config('app.test_otp') && (preg_match('/^\+97211111\d{4}$/', $phone))) {
         Log::debug("Test phone number, not sending OTP");
         $otp = config('app.test_otp');
         $isTestPhone = true;
      } else {
         Log::debug("Not a Test phone number, sending OTP");
      }
      if ($user) {
         Log::debug("user found");
         $user->otp = $otp;
         $user->save();
      } else {
         $uid = uniqid();
         $password = Hash::make('Pakistan.1947.nuricasting');
         Log::debug("Generated UID: " . $uid);
         Log::debug("user not found");
         User::create(['name' => $uid, 'password' => $password, 'phone' => $phone, 'email' => $phone, 'firebase_id' => $uid, 'otp' => $otp]);
      }
      if ($isTestPhone) {
         Log::debug("Test phone number, not sending OTP");
         return response()->json(['status' => 'success', 'data' => null, 'message' => 'Otp sent successfully!']);
      }
      $sid = config('app.TWILIO_SID');
      $authToken = config('app.TWILIO_AUTH_TOKEN');
      $twilioNumber = config('app.TWILIO_PHONE_NUMBER');
      $message = 'Your otp for login is ' . $otp;
      try {
         $client = new Client($sid, $authToken);
         $client->messages->create($phone, [
            'from' => $twilioNumber,
            'body' => $message,
         ]);
         Log::info("SMS sent successfully to $phone");
         return response()->json(['status' => 'success', 'data' => null, 'message' => 'Otp sent successfully!']);
      } catch (\Exception $e) {
         Log::error("Failed to send SMS: " . $e->getMessage());
         return response()->json(['status' => 'error', 'data' => null, 'message' => $e->getMessage()]);
      }
   }

   public function verifyOtp(Request $request)
   {
      $phone = $request->phone;
      $otp = $request->otp;
      if (!$phone) {
         return response()->json(['status' => 'error', 'data' => null, 'message' => 'Phone number is required!']);
      }
      if (!$otp) {
         return response()->json(['status' => 'error', 'data' => null, 'message' => 'Otp is required!']);
      }
      $user = User::where('phone', $phone)->where('otp', $otp)->first();
      if ($user) {
         Log::debug("Otp verified $phone");
         $user->update(['otp' => null, 'otp_verified' => true]);
         $user = $user->only(['phone', 'firebase_id']);
         return response()->json(['status' => 'success', 'data' => $user, 'message' => 'Otp verified successfully!']);
      }
      Log::debug("Otp not verified $phone");
      return response()->json(['status' => 'error', 'data' => null, 'message' => 'Invalid Otp!']);
   }
}
