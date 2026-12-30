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
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Form\Block\SocialLinksPreviewType;
use c975L\SocialBundle\Form\Block\SocialLinksType;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Asset;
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

// Edits the fixed-kind "social_links" Block, not pickable so editors cannot create separate copies
class SocialLinksCrudController extends AbstractCrudController
{
    private const string KIND = 'social_links';

    public function __construct(
        private readonly ConfigServiceInterface $configService,
        private readonly BlockRepository $blockRepository,
        private readonly AdminUrlGenerator $adminUrlGenerator,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Block::class;
    }

    // Redirects to the existing singleton, as findOneByKind() is unordered and a duplicate hides the newest links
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
            ->setEntityLabelInSingular(t('label.social_links', [], 'social'))
            ->setEntityLabelInPlural(t('label.social_links', [], 'social'))
            ->setEntityPermission($this->configService->get('site-role-editor'))
            // Restores the icon picker theme that EasyAdmin's "ea.crud.formThemes only" drops, else a plain text input
            ->addFormTheme('@c975LUi/form/icon_picker_theme.html.twig')
            // Overrides how each SocialLinkEntryType is rendered inside the "links" CollectionType - see the template for why this is needed instead of EasyAdmin's default rendering.
            ->addFormTheme('@c975LSocial/management/social_link_entry_form_theme.html.twig')
            // Renders the rendered-links preview below the "links" list - see social_links_preview_theme.html.twig and SocialLinksPreviewType
            ->addFormTheme('@c975LSocial/management/social_links_preview_theme.html.twig')
            // Single-row index (it's a singleton): showing Edit/Delete inline avoids an extra click through the "..." dropdown to reach them.
            ->showEntityActionsInlined()
            ->overrideTemplate('crud/index', '@c975LSocial/management/social_links_crud_index.html.twig')
            ->overrideTemplate('crud/edit', '@c975LSocial/management/social_links_crud_edit.html.twig')
            ->overrideTemplate('crud/new', '@c975LSocial/management/social_links_crud_new.html.twig')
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
        // Read once for the preview, only populated on New/Edit where the entity is already resolved
        $data = $this->getContext()?->getEntity()?->getInstance()?->getData() ?? [];

        return [
            ...$this->indexFields(),
            ...$this->formFields(),
            ...$this->previewFields($data),
        ];
    }

    // The one virtual index column listing the links a Block holds, a network per line
    private function indexFields(): array
    {
        return [
            // Fake property name keeps the virtual field on its template, since a mapped one becomes an ArrayField
            Field::new('socialLinksList', t('label.social_links', [], 'social'))
                ->onlyOnIndex()
                ->setValue('')
                ->setSortable(false)
                ->setTemplatePath('@c975LSocial/management/social_links_field.html.twig'),
        ];
    }

    // The editor itself
    private function formFields(): array
    {
        return [
            // HiddenField since other field types reshape the "data" array, adding field-collection.js by hand for add/delete
            HiddenField::new('data')
                ->setLabel(t('label.social_links', [], 'social'))
                ->setFormType(SocialLinksType::class)
                ->addJsFiles(Asset::fromEasyAdminAssetPackage('field-collection.js')->onlyOnForms())
                ->onlyOnForms(),
        ];
    }

    // Static preview of the links as last saved
    private function previewFields(array $data): array
    {
        return [
            // Static preview of saved links, unmapped since Block has no such property for the data mapper
            Field::new('socialLinksPreview')
                ->setLabel(t('label.preview', [], 'social'))
                ->setValue('')
                ->setFormType(SocialLinksPreviewType::class)
                ->setFormTypeOptions([
                    'mapped' => false,
                    'intro' => $data['intro'] ?? '',
                    'links' => $data['links'] ?? [],
                    'display_label' => $data['displayLabel'] ?? true,
                    'icon_style' => $data['iconStyle'] ?? 'minimal',
                ])
                ->onlyOnForms(),
        ];
    }
}
