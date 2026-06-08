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

        // Self-hosted redirect relay on a domain we control. Google then only ever sees ONE
        // redirect domain across the whole multisite, sidestepping Google's 10-domain cap
        // (https://support.google.com/cloud/answer/7650096) with no dependency on Verbb's
        // dev-only formie.verbb.io proxy. Our relay forwards `code`/`state` to `return`.
        if ($proxyHost = App::parseEnv('$SSO_PROXY_HOST')) {
            return rtrim($proxyHost, '/') . '?return=' . rawurlencode($uri);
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