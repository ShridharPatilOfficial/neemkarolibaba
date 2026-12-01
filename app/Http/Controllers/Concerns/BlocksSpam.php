<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

/**
 * Anti-spam checks for the public Contact and Join Us forms.
 *
 *  - Honeypot: a hidden "company_website" field people never see; bots fill it.
 *  - Speed check: the form must be open for at least a few seconds before it
 *    is submitted (bots post instantly).
 *  - No links: messages may not contain web addresses (all link-spam does).
 *
 * Bots caught by the honeypot/speed check get the normal success message but
 * nothing is saved, so they learn nothing.
 */
trait BlocksSpam
{
    /** Name of the hidden honeypot input rendered in the form. */
    protected string $honeypotField = 'company_website';

    /** Minimum seconds between opening the form and submitting it. */
    protected int $minSecondsToSubmit = 3;

    /** Call when the form page is shown. */
    protected function startFormTimer(Request $request, string $key): void
    {
        $request->session()->put($key, time());
    }

    /** True when the submission looks automated (honeypot filled or too fast). */
    protected function looksLikeBot(Request $request, string $timerKey): bool
    {
        if (filled($request->input($this->honeypotField))) {
            return true;
        }

        $openedAt = (int) $request->session()->get($timerKey, 0);

        // No timer = the form page was never opened in this session.
        return $openedAt === 0 || (time() - $openedAt) < $this->minSecondsToSubmit;
    }

    /** Validation rule that rejects web links (http://, www., site.com/page). */
    protected function noLinksRule(): string
    {
        return 'not_regex:/(https?:\/\/|www\.|[a-z0-9-]+\.[a-z]{2,}\/\S)/i';
    }

    /** Message shown when someone includes a link. */
    protected function noLinksMessage(): string
    {
        return 'Please remove web links from your message (no http://, www. or website addresses).';
    }

    /** Validation rule for email: standard format, and no characters that could hide code. */
    protected function safeEmailRules(): array
    {
        return ['required', 'email:rfc,strict', 'max:100', 'not_regex:/[<>"\'`\s]/'];
    }
}
