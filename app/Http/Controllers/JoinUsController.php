<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\BlocksSpam;
use App\Models\JoinUsSubmission;
use Illuminate\Http\Request;

class JoinUsController extends Controller
{
    use BlocksSpam;

    private const SUCCESS = 'Thank you for joining us! We will get back to you soon.';

    public function index(Request $request)
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $request->session()->put('captcha_join', $num1 + $num2);
        $this->startFormTimer($request, 'join_form_opened');

        return view('join-us', compact('num1', 'num2'));
    }

    public function store(Request $request)
    {
        // Bots: pretend it worked, save nothing.
        if ($this->looksLikeBot($request, 'join_form_opened')) {
            return back()->with('success', self::SUCCESS);
        }

        $request->validate([
            'name'    => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'phone'   => ['required', 'regex:/^[6789]\d{9}$/'],
            'email'   => $this->safeEmailRules(),
            'message' => ['required', 'string', 'max:1000', 'regex:/^[^<>{}]*$/', $this->noLinksRule()],
            'captcha' => ['required', 'integer'],
        ], [
            'name.regex'        => 'Name may only contain letters and spaces.',
            'phone.regex'       => 'Enter a valid 10-digit Indian mobile number.',
            'email.not_regex'   => 'Please enter a normal email address.',
            'message.regex'     => 'Message must be plain text only (no special characters like <, >, {, }).',
            'message.not_regex' => $this->noLinksMessage(),
            'captcha.required'  => 'Please answer the security question.',
        ]);

        if ((int) $request->captcha !== (int) $request->session()->get('captcha_join')) {
            return back()->withErrors(['captcha' => 'Incorrect answer. Please try again.'])->withInput();
        }

        $message = strip_tags(trim($request->message));

        // Same email + same message again within a day: ignore the repeat.
        $isDuplicate = JoinUsSubmission::where('email', $request->email)
            ->where('message', $message)
            ->where('created_at', '>=', now()->subDay())
            ->exists();

        if (!$isDuplicate) {
            JoinUsSubmission::create([
                'name'       => strip_tags(trim($request->name)),
                'phone'      => $request->phone,
                'email'      => $request->email,
                'message'    => $message,
                'ip_address' => $request->ip(),
            ]);
        }

        $request->session()->forget(['captcha_join', 'join_form_opened']);

        return back()->with('success', self::SUCCESS);
    }
}
