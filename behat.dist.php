<?php

declare(strict_types=1);

use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Profile;
use Behat\Config\Suite;
use Behat\Config\TesterOptions;
use FriendsOfBehat\SymfonyExtension\ServiceContainer\SymfonyExtension;
use SwagIndustries\Melodiia\Tests\Behat\Context\BasicsContext;
use SwagIndustries\Melodiia\Tests\Behat\Context\ErrorContext;
use SwagIndustries\Melodiia\Tests\Behat\Context\TodoContext;

$profile = (new Profile('default'))
    ->withSuite(
        (new Suite('default'))
            ->withContexts(BasicsContext::class, TodoContext::class, ErrorContext::class)
    )
    ->withExtension(new Extension(SymfonyExtension::class, [
        'bootstrap' => 'tests/TestApplication/config/bootstrap.php',
        'kernel' => [
            'class' => 'TestApplication\Kernel',
        ],
    ]))
;

// Set by the CI job running with the lowest dependencies: old releases of third-party packages
// trigger PHP 8.4 deprecations, which Behat would otherwise turn into failures.
// Tester options are not configurable from PHP with Behat 3.
if (getenv('BEHAT_IGNORE_DEPRECATIONS') && method_exists($profile, 'withTesterOptions')) {
    $profile = $profile->withTesterOptions(
        (new TesterOptions())->withErrorReporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED)
    );
}

return (new Config())->withProfile($profile);
