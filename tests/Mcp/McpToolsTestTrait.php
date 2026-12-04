<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Mcp;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Mcp\SocialMcpAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\ConstraintViolation;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;

// The seams the plan's tools are tested with: the editor's access, a validator passing or refusing, and the entity manager a refused rewrite is taken back through
trait McpToolsTestTrait
{
    // The access of an editor, or of an account that is none
    private function access(bool $granted): SocialMcpAccess
    {
        return new SocialMcpAccess($this->editorConfig(), $this->security($granted));
    }

    // The configuration naming ROLE_EDITOR for every role asked
    private function editorConfig(): ConfigServiceInterface
    {
        $config = $this->createStub(ConfigServiceInterface::class);
        $config->method('get')->willReturn('ROLE_EDITOR');

        return $config;
    }

    // The security granting every role, or none
    private function security(bool $granted): Security
    {
        $security = $this->createStub(Security::class);
        $security->method('isGranted')->willReturn($granted);

        return $security;
    }

    // A validator finding nothing, or the one violation given on its property
    private function validator(?string $message = null, ?string $property = null): ValidatorInterface
    {
        $validator = $this->createStub(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList(null === $message ? [] : [new ConstraintViolation($message, null, [], null, $property, null)]));

        return $validator;
    }

    // The entity manager expecting the refused row refreshed and nothing flushed
    private function refreshingEntityManager(): EntityManagerInterface
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('refresh');
        $entityManager->expects($this->never())->method('flush');

        return $entityManager;
    }
}
