<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Management;

use c975L\ConfigBundle\Management\ExportProviderInterface;
use c975L\UiBundle\Repository\BlockRepository;

// Export for singleton Blocks matched by "kind", which Page and Menu walks never reach, only "data"
abstract class SingletonBlockExportProvider implements ExportProviderInterface
{
    public function __construct(
        private readonly BlockRepository $blockRepository,
    ) {
    }

    public function exportAll(): array
    {
        $block = $this->blockRepository->findOneByKind($this->getKind());
        if (null === $block) {
            return ['items' => [], 'files' => []];
        }

        return ['items' => [['data' => $block->getData()]], 'files' => []];
    }
}
