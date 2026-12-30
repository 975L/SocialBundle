<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;

// Guards against acting on networks from imported databases holding production tokens
class ProductionGuard
{
    public function __construct(
        #[Autowire(param: 'kernel.environment')]
        private readonly string $environment = 'prod',
    ) {
    }

    // Whether single-use refresh tokens may be spent and planned posts sent from here
    public function isProduction(): bool
    {
        return 'prod' === $this->environment;
    }
}
