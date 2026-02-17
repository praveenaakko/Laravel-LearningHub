<?php

namespace App\Http\Controllers\Topics\Urls;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class UrlTopicController extends Controller
{
    public function index(Request $request): View
    {
        $sampleSlug = 'demo-post-slug';

        $signedUrl = URL::signedRoute('topics.urls.signed', [
            'slug' => $sampleSlug,
            'ref' => 'learning-hub',
        ]);

        $temporarySignedUrl = URL::temporarySignedRoute(
            'topics.urls.temporary',
            Carbon::now()->addMinutes(10),
            ['slug' => $sampleSlug]
        );

        URL::forceScheme('https');
        $forcedHttpsRoute = route('topics.urls.params', [
            'name' => 'laravel',
            'tab' => 'security',
        ]);
        URL::forceScheme(null);

        return view('topics.urls', [
            'sampleSlug' => $sampleSlug,
            'currentUrl' => url()->current(),
            'fullUrl' => url()->full(),
            'profileUrl' => url('/profile'),
            'paramsUrl' => route('topics.urls.params', ['name' => 'mentor', 'tab' => 'advanced']),
            'assetLogoUrl' => asset('favicon.ico'),
            'assetManifestUrl' => asset('build/manifest.json'),
            'signedUrl' => $signedUrl,
            'temporarySignedUrl' => $temporarySignedUrl,
            'temporarySignedExpiresAt' => Carbon::now()->addMinutes(10)->toDateTimeString(),
            'forcedHttpsRoute' => $forcedHttpsRoute,
            'requestScheme' => $request->getScheme(),
        ]);
    }

    public function params(string $name, ?string $tab = null): View
    {
        return view('topics.urls-params', [
            'name' => $name,
            'tab' => $tab,
        ]);
    }

    public function postShow(Post $post): View
    {
        return view('topics.urls-post', [
            'post' => $post,
        ]);
    }

    public function signed(Request $request): View
    {
        return view('topics.urls-signed', [
            'slug' => (string) $request->query('slug', ''),
            'ref' => (string) $request->query('ref', ''),
            'validSignature' => $request->hasValidSignature(),
        ]);
    }

    public function temporary(Request $request): View
    {
        return view('topics.urls-temporary', [
            'slug' => (string) $request->query('slug', ''),
            'validSignature' => $request->hasValidSignature(),
        ]);
    }

    public function redirectToHub(): RedirectResponse
    {
        return redirect()->route('home');
    }

    public function redirectToParams(): RedirectResponse
    {
        return redirect()->route('topics.urls.params', [
            'name' => 'redirected-user',
            'tab' => 'redirect-example',
        ]);
    }
}
