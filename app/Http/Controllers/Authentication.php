<?php

namespace App\Http\Controllers;

use App\Http\Middleware\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Enums\UserType;

class Authentication extends Controller
{
    public $helper;

    public $providerDetails = null;

    const ROLE_AUTHENTICATE = 1;

    public function __construct()
    {
        /**
         * Create Helper instance
         */
        $this->helper = app(Helper::class);
    }

    public function redirectToProvider($provider = 'google')
    {
        return Socialite::driver('google')->redirect();
    }

    public function register()
    {
        return view('pages.register');
    }

    public function onBoarding()
    {
        // dd(session()->get('on_boarding_auth_token'));

        return view('pages.on-boarding.login');
    }

    public function storeRegister()
    {
        $registerRequest = $this->providerDetails;

        // Non provider registers.
        if (empty($registerRequest)) {
            request()->validate([
                'username' => 'required|max:15',
                'email' => 'required|email',
            ], [
                'username.max' => 'Field can only contain maximum 15 length.'
            ]);

            $registerRequest = array_merge(request()->only([
                'username', 'email', 'password'
            ]), [
                'role' => $this->getUserDefaultRole()
            ]);
        }

        $response = $this->helper->strapiRequest('/users', $registerRequest, 'post');

        // SSO - STRAPI Provider
        if (! empty($this->providerDetails)) {
            return $response;
        }

        if (! empty($response['error'])) {
            return response($response, 422);
        }

        return response($response);
    }

    public function login()
    {
        // return 1;
        request()->validate([
            "email" =>  'required|email',
            "password" =>  'required',
            "redirect_url" =>  'nullable|url',
            "user_type" =>  'nullable|in:'. implode(',', UserType::allUserTypes()),
        ],[
            "email",
            "password",
            "user_type",
            "redirect_url",
        ]);

        // return request()->all();

        $response = $this->helper->strapiRequest('/auth/local', [
             "identifier" => request("email"),
             "password" => request("password"),  
        ], 'post');

        if (! empty($response["error"])) {
            return response()->json([
                "message" => "Invalid email or password.",
            ],  422);
        }

        $user = $response["user"];

        // For onboarding user: Verify user type
        if (request("user_type") == UserType::ON_BOARDING 
            && $user["user_type"] != UserType::ON_BOARDING) {

            return response()->json([
                "message" => "Invalid email or password.",
            ],  422);
        }

        // For clinet user: Verify user type
        if (in_array(request("user_type"), [UserType::CLIENT, null, ""])
            && ! in_array($user["user_type"], [UserType::CLIENT, null, ""])) {

            return response()->json([
                "message" => "Invalid email or password.",
            ],  422);
        }

        // Create session based on user type.
        if (in_array(request("user_type"), [UserType::ON_BOARDING, null, ""])) {
            session()->put("on_boarding_auth_token", $response["jwt"]);

            session()->put("on_boarding_user", $user);
        } else if(in_array($user["user_type"], [UserType::CLIENT, null, ""])) {
            session()->put("client_auth_token", $response["jwt"]);

            session()->put("client_user", $user);
        }

        return response()->json([
            "data" => [
                "auth_token" => $response["jwt"],
                "redirect_url" => empty(request("redirect_url")) ? route("on_boarding") : request("redirect_url"),
            ]
        ]);
    }

    public function googleCallback()
    {
        try {
            // $user = Socialite::driver('google')->user();
            $user = Socialite::driver('google')->stateless()->user();

            $email = $user->getEmail();
            $name = $user->getName();

        } catch(\Exception $e) {
            echo $e->getMessage();
            echo "\nInvalid request";

            return;
        }

        // Get response
        $userResponse = $this->helper->strapiRequest('/users', [
            "filters" => [
                "email" => [
                    "\$eq" => $email,
                ]
            ]
        ], 'get');

        if (! empty($userResponse['error'])) {
            return redirect()->route('register')->withError('Oops! something went wrong');
        }

        if( ! empty($userResponse)) {
            return redirect()->route('register')->withError('Already! you have registered.');
        }

        $this->setProviderDetails([
            "role" => $this->getUserDefaultRole(),
            "email" => $email,
            "provider" => "google",
            "username" => $name,
            "password" => Str::random(20),
            "confirmed" => true
        ]);

        $strapiResponse = $this->storeRegister();

        if (! empty($strapiResponse['error'])) {
            return redirect()->route('register')->withError($strapiResponse['error']);
        }

        return redirect()->route('success_register');
        // return redirect()->route('register')->withSuccess('You have registered successfully');
    }

    public function setProviderDetails($payload)
    {
        $this->providerDetails = $payload;
    }

    public function getUserDefaultRole()
    {
        $defaultUserRole = getGlobalEntity('default_user_role_id');

        return empty($defaultUserRole) ? self::ROLE_AUTHENTICATE : ($defaultUserRole['value'] ?? self::ROLE_AUTHENTICATE);
    }

    public function success()
    {
        return view('pages.register-success');
    }
}