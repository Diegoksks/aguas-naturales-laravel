<?php

namespace App\Http\Controllers;

use App\Models\Opinion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CampaignController extends Controller
{
    private const VISITOR_COOKIE = 'campaign_visitor';

    public function show(Request $request): View
    {
        $language = $this->language($request);
        $visitor = $request->cookie(self::VISITOR_COOKIE);
        if (! is_string($visitor)) {
            $visitor = Str::random(48);
            Cookie::queue(self::VISITOR_COOKIE, $visitor, 60 * 24 * 365);
        }

        return view('campaign', [
            'language' => $language,
            'copy' => config("campaign.copy.$language"),
            'languages' => config('campaign.languages'),
            'total' => Opinion::count(),
            'supported' => Opinion::where('browser_key', hash('sha256', $visitor))->exists(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $language = $this->language($request);
        $return = redirect()->route('campaign.show', ['lang' => $language]);
        $visitor = $request->cookie(self::VISITOR_COOKIE);
        if (! is_string($visitor)) {
            return $return->with('reload_form', true);
        }

        $copy = config("campaign.copy.$language");
        $validator = Validator::make($request->all(), [
            'opinion' => ['required', 'string', 'max:800'],
        ], [
            'opinion.required' => $copy['invalid'],
            'opinion.string' => $copy['invalid'],
            'opinion.max' => $copy['invalid'],
        ]);
        if ($validator->fails()) {
            return $return->withErrors($validator)->withInput($request->only('opinion'));
        }

        Opinion::firstOrCreate(['browser_key' => hash('sha256', $visitor)], [
            'language' => $language,
            'body' => $validator->validated()['opinion'],
        ]);

        return $return;
    }

    private function language(Request $request): string
    {
        $language = $request->query('lang', 'es');

        return is_string($language) && array_key_exists($language, config('campaign.languages'))
            ? $language
            : 'es';
    }
}
