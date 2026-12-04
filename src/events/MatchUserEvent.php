<?php
namespace verbb\sociallogin\events;

use verbb\sociallogin\base\Provider;

use craft\elements\User;
use craft\events\CancelableEvent;

use verbb\auth\models\UserProfile;

class MatchUserEvent extends CancelableEvent
{
    // Properties
    // =========================================================================

    public ?string $matchUserSource = null;

    public ?string $matchUserDestination = null;

    public ?UserProfile $userProfile = null;
    public ?Provider $provider = null;

    public ?User $user = null;

    // Set the inherited `handled` (yii\base\Event::$handled, default false) to true to make `user` the final
    // answer (even when null), skipping the plugin's own matching. Don't redeclare it here: Event declares it
    // untyped, so a typed redeclaration is a fatal error when this class loads.
}
