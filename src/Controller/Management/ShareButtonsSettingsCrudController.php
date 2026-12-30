<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Controller\Management;

use c975L\ConfigBundle\Management\EasyAdminActionHelper;
use c975L\ConfigBundle\Repository\ConfigRepository;
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Form\Block\ShareButtonsSettingsType;
use c975L\SocialBundle\Form\Block\ShareButtonsStylePreviewType;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use c975L\UiBundle\Service\ConfigEditUrlResolver;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\HiddenField;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

use function Symfony\Component\Translation\t;

// Edits the "share_buttons_settings" singleton in Block JSON, with no table, "share_buttons_display" pointing to it
class ShareButtonsSettingsCrudController extends AbstractCrudController
{
    private const string KIND = 'share_buttons_settings';

    // The site-wide switch the share buttons band is drawn under (see ShareButtonsExtension and default.html.twig)
    private const string SWITCH_SLUG = 'social-enable-share-buttons';

    public function __construct(
        private readonly ConfigServiceInterface $configService,
        private readonly BlockRepository $blockRepository,
        private readonly AdminUrlGenerator $adminUrlGenerator,
        private readonly TranslatorInterface $translator,
        private readonly ConfigRepository $configRepository,
        private readonly ConfigEditUrlResolver $configEditUrlResolver,
    ) {
    }

    // The band turned off, the index says so, with the switch's edit url for an admin - ConfigCrudController denying anything below that role
    #[\Override]
    public function configureResponseParameters(KeyValueStore $responseParameters): KeyValueStore
    {
        $enabled = $this->configService->getBool($this->configService->get(self::SWITCH_SLUG));

        $responseParameters->set('share_buttons_enabled', $enabled);
        $responseParameters->set('share_buttons_switch_url', $enabled || !$this->isGranted($this->configService->get('site-role-admin')) ? null : $this->configEditUrlResolver->resolve($this->configRepository->findOneBySlug(self::SWITCH_SLUG)));

        return $responseParameters;
    }

    public static function getEntityFqcn(): string
    {
        return Block::class;
    }

    // Redirects to editing the existing singleton, since a duplicate "share_buttons_settings" row fails silently
    #[\Override]
    public function new(AdminContext $context): KeyValueStore | Response
    {
        $existing = $this->blockRepository->findOneByKind(self::KIND);
        if (null !== $existing) {
            return $this->redirect(
                $this->adminUrlGenerator
                    ->setController(self::class)
                    ->setAction(Action::EDIT)
                    ->setEntityId($existing->getId())
                    ->generateUrl()
            );
        }

        return parent::new($context);
    }

    #[\Override]
    public function createIndexQueryBuilder(...$args): QueryBuilder
    {
        return parent::createIndexQueryBuilder(...$args)
            ->andWhere('entity.kind = :kind')
            ->setParameter('kind', self::KIND)
        ;
    }

    #[\Override]
    public function createEntity(string $entityFqcn): Block
    {
        return new Block()->setKind(self::KIND);
    }

    #[\Override]
    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular(t('label.share_buttons_settings', [], 'social'))
            ->setEntityLabelInPlural(t('label.share_buttons_settings', [], 'social'))
            ->setEntityPermission($this->configService->get('site-role-editor'))
            // Renders the style preview below the style <select> - see share_buttons_style_preview_theme.html.twig and ShareButtonsStylePreviewType
            ->addFormTheme('@c975LSocial/management/share_buttons_style_preview_theme.html.twig')
            // Single-row index (it's a singleton): showing Edit/Delete inline avoids an extra click through the "..." dropdown to reach them.
            ->showEntityActionsInlined()
            ->overrideTemplate('crud/index', '@c975LSocial/management/share_buttons_settings_crud_index.html.twig')
            ->overrideTemplate('crud/edit', '@c975LSocial/management/share_buttons_settings_crud_edit.html.twig')
            ->overrideTemplate('crud/new', '@c975LSocial/management/share_buttons_settings_crud_new.html.twig')
        ;
    }

    #[\Override]
    public function configureActions(Actions $actions): Actions
    {
        $role = $this->configService->get('site-role-editor');

        // Lets the admin back out of a create/edit without saving - mirrors EasyAdmin's own built-in actions (linkToCrudAction targeting INDEX, same as Action::INDEX itself)
        $cancelAction = Action::new('cancel', $this->translator->trans('action.cancel', [], 'EasyAdminBundle'), 'fa fa-times')
            ->linkToCrudAction(Action::INDEX);

        // EasyAdmin's own Edit and Delete as icons on the list, their label kept as the title
        EasyAdminActionHelper::iconOnlyDefaults($actions, $this->translator);

        return $actions
            ->add(Crud::PAGE_NEW, $cancelAction)
            ->add(Crud::PAGE_EDIT, $cancelAction)
            ->setPermission(Action::INDEX, $role)
            ->setPermission(Action::NEW, $role)
            ->setPermission(Action::EDIT, $role)
            ->setPermission(Action::DELETE, $role)
            // Detail adds no information beyond what edit already shows
            ->disable(Action::DETAIL)
        ;
    }

    #[\Override]
    public function configureFields(string $pageName): iterable
    {
        return [
            // Virtual index columns summarizing "data" (see SocialLinksCrudController for why these use a fake property name + setValue('') instead of a real, Doctrine-mapped one)
            Field::new('shareButtonsNetworks', t('label.networks', [], 'social'))
                ->onlyOnIndex()
                ->setValue('')
                ->formatValue(static fn (mixed $value, Block $entity): string => implode(', ', $entity->getData()['networks'] ?? [])),
            // Shows the form's defaults, as singletons still holding the old single "style" have neither value saved
            Field::new('shareButtonsStyle', t('label.style', [], 'social'))
                ->onlyOnIndex()
                ->setValue('')
                ->formatValue(function (mixed $value, Block $entity): string {
                    $data = $entity->getData();

                    return implode(' / ', [
                        $this->translator->trans('label.shape_' . ($data['shape'] ?? 'wide'), [], 'social'),
                        $this->translator->trans('label.fill_' . ($data['fill'] ?? 'solid'), [], 'social'),
                    ]);
                }),

            // HiddenField, not Field/TextField: see SocialLinksCrudController for why a plain Field gets silently rebuilt into an ArrayField/TextField that crashes against a JSON column
            HiddenField::new('data')
                ->setLabel(t('label.share_buttons_settings', [], 'social'))
                ->setFormType(ShareButtonsSettingsType::class)
                ->onlyOnForms(),

            // Live preview through ShareButtonsStylePreviewType, unmapped since Block has no such property to read
            Field::new('shareButtonsStylePreview')
                ->setLabel(t('label.style_preview', [], 'social'))
                ->setValue('')
                ->setFormType(ShareButtonsStylePreviewType::class)
                ->setFormTypeOption('mapped', false)
                ->onlyOnForms(),
        ];
    }
}
