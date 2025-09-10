<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * Redirect path after successful password reset.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the password reset form.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string|null  $token
     * @return \Illuminate\Contracts\View\View
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Override default reset response to send custom email notification.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function sendResetResponse(Request $request, $response)
    {
        // Use the email from the request to avoid relying on an authenticated user instance.
        $email = $request->input('email');

        try {
            if ($email) {
                $url = url('/login');

                Mail::send('emails.reset_password', ['url' => $url], function ($message) use ($email) {
                    $message->to($email);
                    $message->subject('Password Berhasil Direset');
                });
            } else {
                Log::warning('ResetPasswordController: tidak ada email di request untuk dikirim notifikasi reset.');
            }
        } catch (\Throwable $e) {
            // Log error supaya bisa dicek kalau email gagal
            Log::error('Gagal mengirim email reset password: ' . $e->getMessage());
        }

        return redirect($this->redirectPath())
            ->with('status', trans($response));
    }
}
