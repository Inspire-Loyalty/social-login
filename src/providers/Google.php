<?php
namespace verbb\sociallogin\providers;

use verbb\sociallogin\base\OAuthProvider;

use craft\helpers\App;

use verbb\auth\providers\Google as GoogleProvider;

class Google extends OAuthProvider
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return GoogleProvider::class;
    }

    
    // Properties
    // =========================================================================

    public static string $handle = 'google';
    public ?string $proxyRedirect = null;


    // Public Methods
    // =========================================================================

    public function getProxyRedirect(): ?bool
    {
        return App::parseBooleanEnv($this->proxyRedirect);
    }

    public function getRedirectUri(): ?string
    {
        $uri = parent::getRedirectUri();

        // Self-hosted PATH-based redirect relay on a domain we control. Google then only ever
        // sees ONE redirect *domain* across the whole multisite, sidestepping Google's 10-domain
        // cap (https://support.google.com/cloud/answer/7650096). The originating site's callback
        // host is carried in the URL PATH, NOT a query string — Google forbids query strings in
        // redirect_uris and exact-matches everything else, so `?return=` never matches. One
        // registered redirect URI per site, all on the relay domain: 1 of Google's 10 redirect
        // domains, up to its 100-URI cap. The relay rebuilds https://<host>/social-login/auth/callback
        // and forwards Google's code/state.
        if ($proxyHost = App::parseEnv('$SSO_PROXY_HOST')) {
            if ($host = parse_url((string)$uri, PHP_URL_HOST)) {
                return rtrim($proxyHost, '/') . '/' . $host;
            }
        }

        // Allow a proxy to our server to forward on the request - just for local dev ease
        if ($this->getProxyRedirect()) {
            return "https://formie.verbb.io?return=$uri";
        }

        return $uri;
    }

    public function getAuthorizationUrlOptions(): array
    {
        $options = parent::getAuthorizationUrlOptions();
        $options['access_type'] = 'offline';
        $options['prompt'] = 'consent';
        
        return $options;
    }

    public function getUserProfileFields(): array
    {
        return [
            'name',
            'firstName',
            'lastName',
            'locale',
            'hostedDomain',
            'avatar',
        ];
    }

}