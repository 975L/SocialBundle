<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Form;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Entity\SocialPostTarget;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use function Symfony\Component\Translation\t;

// Whether one video is made for kids, which YouTube asks of every upload: the site's own setting unless the post says otherwise, for a children's channel to speak to the parents too
class YoutubeOptionsType extends AbstractType
{
    public function __construct(
        private readonly ConfigServiceInterface $configService,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $forKids = $this->configService->getBool($this->configService->get('social-youtube-made-for-kids'));

        $builder->add(SocialPostTarget::MADE_FOR_KIDS, ChoiceType::class, [
            'label' => t('label.social_youtube_kids', [], 'social'),
            'help' => t('help.social_youtube_kids', [], 'social'),
            'choices' => [
                'label.social_youtube_kids_yes' => true,
                'label.social_youtube_kids_no' => false,
            ],
            'choice_translation_domain' => 'social',
            // Left on it, the post follows the site's setting, said here as it stands
            'placeholder' => t($forKids ? 'label.social_youtube_kids_default_yes' : 'label.social_youtube_kids_default_no', [], 'social'),
            'required' => false,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'label' => t('label.social_youtube_options', [], 'social'),
        ]);
    }
}
