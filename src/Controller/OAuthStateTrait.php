<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Controller;

use c975L\SocialBundle\Controller\Management\SocialConnectionsController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

use function Symfony\Component\Translation\t;

// Session state sent with OAuth consent, without which a followed link could plant an attacker's code
trait OAuthStateTrait
{
    // A new state, held until the callback
    private function newState(Request $request): string
    {
        $state = bin2hex(random_bytes(16));
        $request->getSession()->set(self::SESSION_STATE, $state);

        return $state;
    }

    // The code the callback received, null when the state is not the one held or no code came back - the held state spent either way
    private function callbackCode(Request $request): ?string
    {
        $expected = $request->getSession()->remove(self::SESSION_STATE);
        $code = $request->query->get('code');

        return \is_string($expected) && $expected === $request->query->get('state') && \is_string($code) && '' !== $code ? $code : null;
    }

    // Trades the code before writing anything, so a failed reconnection keeps the working connection
    /**
     * @template T of array
     *
     * @param callable(string): T $connect
     *
     * @return T|RedirectResponse
     */
    private function callbackConnection(Request $request, string $refusedKey, callable $connect): array | RedirectResponse
    {
        $code = $this->callbackCode($request);
        if (null === $code) {
            $this->addFlash('danger', t($refusedKey, [], 'social'));

            return $this->redirectToRoute(SocialConnectionsController::ROUTE);
        }

        try {
            return $connect($code);
        } catch (\Throwable $exception) {
            $this->addFlash('danger', htmlspecialchars($exception->getMessage()));

            return $this->redirectToRoute(SocialConnectionsController::ROUTE);
        }
    }
}
