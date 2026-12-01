<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\FiltersAdminList;
use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\JoinUsSubmission;
use App\Models\VisitorLog;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    use FiltersAdminList;

    public function joinUs(Request $request)
    {
        $query = JoinUsSubmission::query();
        $this->applySearch($query, ['name', 'email', 'phone', 'message']);
        $submissions = $this->applyListOrder($query)->paginate(50)->withQueryString();
        JoinUsSubmission::where('is_read', false)->update(['is_read' => true]);
        $ipInfo = $this->ipDetails($submissions->items());

        return view('admin.submissions.join-us', compact('submissions', 'ipInfo'));
    }

    public function contact(Request $request)
    {
        $query = ContactSubmission::query();
        $this->applySearch($query, ['first_name', 'last_name', 'email', 'phone', 'message']);
        $submissions = $this->applyListOrder($query)->paginate(50)->withQueryString();
        ContactSubmission::where('is_read', false)->update(['is_read' => true]);
        $ipInfo = $this->ipDetails($submissions->items());

        return view('admin.submissions.contact', compact('submissions', 'ipInfo'));
    }

    public function destroyJoin(JoinUsSubmission $joinUsSubmission)
    {
        $joinUsSubmission->delete();
        return back()->with('success', 'Submission deleted.');
    }

    public function destroyContact(ContactSubmission $contactSubmission)
    {
        $contactSubmission->delete();
        return back()->with('success', 'Submission deleted.');
    }

    /**
     * Readable details for each submitter's IP, taken from the site's own
     * visitor log (the same geo data used by Visitor Analytics) — no new
     * external lookups. Returns [ip => [...details]] for IPs we have seen.
     */
    private function ipDetails(array $submissions): array
    {
        $ips = collect($submissions)->pluck('ip_address')->filter()->unique()->values();
        if ($ips->isEmpty()) {
            return [];
        }

        return VisitorLog::whereIn('ip_address', $ips)
            ->orderByDesc('geo_resolved')      // prefer rows that have location data
            ->orderByDesc('visited_date')
            ->orderByDesc('id')
            ->get(['ip_address', 'country', 'country_code', 'region', 'city', 'isp',
                   'device_type', 'browser', 'os', 'visited_date', 'geo_resolved'])
            ->unique('ip_address')
            ->mapWithKeys(fn (VisitorLog $log) => [$log->ip_address => [
                'location' => implode(', ', array_filter([$log->city, $log->region, $log->country])) ?: null,
                'flag'     => $this->flagEmoji($log->country_code),
                'isp'      => $log->isp,
                'hosting'  => $this->isHostingNetwork($log->isp),
                'device'   => implode(' · ', array_filter([$log->device_type, $log->browser, $log->os])) ?: null,
                'seen'     => $log->visited_date?->format('d M Y'),
            ]])
            ->all();
    }

    /** Country code (e.g. "IN") to a flag emoji (🇮🇳). */
    private function flagEmoji(?string $code): string
    {
        if (!$code || strlen($code) !== 2 || !ctype_alpha($code)) {
            return '';
        }
        $code = strtoupper($code);

        return mb_chr(ord($code[0]) - 65 + 0x1F1E6) . mb_chr(ord($code[1]) - 65 + 0x1F1E6);
    }

    /**
     * Data-centre / cloud / VPN networks. Real visitors normally come from a
     * home or mobile provider (Jio, Airtel, BSNL…); form spam usually comes
     * from servers like these.
     */
    private function isHostingNetwork(?string $isp): bool
    {
        if (!$isp) {
            return false;
        }
        $keywords = ['amazon', 'aws', 'google', 'microsoft', 'azure', 'digitalocean', 'ovh', 'hetzner',
            'linode', 'akamai', 'vultr', 'contabo', 'hostinger', 'cloudflare', 'oracle', 'alibaba',
            'tencent', 'm247', 'datacamp', 'leaseweb', 'choopa', 'internet vikings', 'hosting',
            'data center', 'datacenter', 'vpn', 'server', 'colocation', 'packethub', 'cdn77'];
        $isp = strtolower($isp);
        foreach ($keywords as $word) {
            if (str_contains($isp, $word)) {
                return true;
            }
        }

        return false;
    }
}
