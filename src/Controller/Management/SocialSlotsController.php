<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Controller\Management;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Entity\SocialSlot;
use c975L\SocialBundle\Form\SocialHighlightType;
use c975L\SocialBundle\Form\SocialSlotType;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Repository\SocialSlotRepository;
use c975L\SocialBundle\Service\SocialSlotCalendar;
use c975L\SocialBundle\Service\SocialSlotRelayer;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Translation\TranslatableMessage;

// The communication plan of the site: its template week, the slots laid by day and time, those meeting another one at the same minute flagged, its highlights of the year and its tone, a slot or a highlight edited or added below them; a series' drafts laid again on its slots once one moved
class SocialSlotsController extends AbstractController
{
    // The dashboard prefixes the AdminRoute name with its own route name (see SocialConnectionsController::ROUTE)
    public const string ROUTE = 'management_social_slots';

    private const string DELETE_ROUTE = 'management_social_slots_delete';

    private const string RELAY_ROUTE = 'management_social_slots_relay';

    private const string HIGHLIGHT_DELETE_ROUTE = 'management_social_slots_highlight_delete';

    private const string CSRF_TOKEN = 'social_slots';

    public function __construct(
        private readonly ConfigServiceInterface $configService,
        private readonly SocialSlotRepository $slotRepository,
        private readonly SocialSeriesRepository $seriesRepository,
        private readonly SocialSlotCalendar $slotCalendar,
        private readonly SocialSlotRelayer $relayer,
        private readonly EntityManagerInterface $entityManager,
        private readonly SocialHighlightRepository $highlightRepository,
    ) {
    }

    // The plan, and the form of the slot or the highlight asked for - a new slot by default - saved then shown on the plan
    #[AdminRoute(path: '/social-slots', name: 'social_slots', options: ['methods' => ['GET', 'POST']])]
    public function index(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $edited = $request->query->has('highlight') ? $this->highlight($request->query->getInt('highlight')) : $this->slot($request->query->getInt('slot'));
        $form = $this->createForm($edited instanceof SocialHighlight ? SocialHighlightType::class : SocialSlotType::class, $edited);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($edited);
            $this->entityManager->flush();
            $this->addFlash('success', new TranslatableMessage($edited instanceof SocialHighlight ? 'flash.social_highlight_saved' : 'flash.social_slot_saved', [], 'social'));

            return $this->redirectToRoute(self::ROUTE);
        }

        // The editor shows below the week only once a slot or a highlight is asked for, or a form came back invalid
        $editing = $request->query->has('slot') || $request->query->has('highlight') || $form->isSubmitted();

        return $this->render('@c975LSocial/management/social_slots.html.twig', ['editing' => $editing] + $this->planValues($form, $edited), new Response(null, $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK));
    }

    // A highlight taken off the plan
    #[AdminRoute(path: '/social-slots/highlight-delete', name: 'social_slots_highlight_delete', options: ['methods' => ['POST']])]
    public function deleteHighlight(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $highlight = $this->highlightRepository->find($request->request->getInt('id'));
        if ($highlight instanceof SocialHighlight && $this->isCsrfTokenValid(self::CSRF_TOKEN, $request->request->getString('token'))) {
            $this->entityManager->remove($highlight);
            $this->entityManager->flush();
            $this->addFlash('success', new TranslatableMessage('flash.social_highlight_deleted', [], 'social'));
        }

        return $this->redirectToRoute(self::ROUTE);
    }

    // A slot taken off the week, the series it served then prolonged at the time of its last post again when it has no other
    #[AdminRoute(path: '/social-slots/delete', name: 'social_slots_delete', options: ['methods' => ['POST']])]
    public function delete(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $slot = $this->slotRepository->find($request->request->getInt('id'));
        if ($slot instanceof SocialSlot && $this->isCsrfTokenValid(self::CSRF_TOKEN, $request->request->getString('token'))) {
            $this->entityManager->remove($slot);
            $this->entityManager->flush();
            $this->addFlash('success', new TranslatableMessage('flash.social_slot_deleted', [], 'social'));
        }

        return $this->redirectToRoute(self::ROUTE);
    }

    // A series' drafts to come laid again on its slots, those approved or gone out left where they are
    #[AdminRoute(path: '/social-slots/relay', name: 'social_slots_relay', options: ['methods' => ['POST']])]
    public function relay(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $series = $this->seriesRepository->find($request->request->getInt('series'));
        if ($series instanceof SocialSeries && $this->isCsrfTokenValid(self::CSRF_TOKEN, $request->request->getString('token'))) {
            $this->addFlash('success', new TranslatableMessage('flash.social_slot_relayed', ['%count%' => $this->relayer->relay($series)], 'social'));
        }

        return $this->redirectToRoute(self::ROUTE);
    }

    // The slot asked for, a new one for none
    private function slot(int $id): SocialSlot
    {
        $slot = 0 === $id ? new SocialSlot() : $this->slotRepository->find($id);
        if (!$slot instanceof SocialSlot) {
            throw $this->createNotFoundException();
        }

        return $slot;
    }

    // The highlight asked for, a new one for none
    private function highlight(int $id): SocialHighlight
    {
        $highlight = 0 === $id ? new SocialHighlight() : $this->highlightRepository->find($id);
        if (!$highlight instanceof SocialHighlight) {
            throw $this->createNotFoundException();
        }

        return $highlight;
    }

    // What the plan shows: the week by day, the slots on a date of the month, the clashes, the series on the slots, the highlights and the tone, with the form below them
    /** @return array<string, mixed> */
    private function planValues(FormInterface $form, SocialSlot | SocialHighlight $edited): array
    {
        $slots = $this->slotRepository->findOrdered();

        return [
            'form' => $form,
            'slot' => $edited instanceof SocialSlot ? $edited : new SocialSlot(),
            'highlight' => $edited instanceof SocialHighlight ? $edited : null,
            'days' => array_map(static fn (int $day): array => array_values(array_filter($slots, static fn (SocialSlot $item): bool => SocialSlot::MONTH_DAY !== $item->getPace() && $day === $item->getWeekday())), range(1, 7)),
            'month_days' => array_values(array_filter($slots, static fn (SocialSlot $item): bool => SocialSlot::MONTH_DAY === $item->getPace())),
            'clashes' => $this->slotCalendar->clashes($slots, new \DateTimeImmutable('today')),
            'series' => $this->seriesRows($slots),
            'highlights' => $this->highlightRepository->findOrdered(),
            'tone' => trim((string) $this->configService->get('social-ai-guidelines')),
            'token' => self::CSRF_TOKEN,
            'delete_url' => $this->generateUrl(self::DELETE_ROUTE),
            'relay_url' => $this->generateUrl(self::RELAY_ROUTE),
            'highlight_delete_url' => $this->generateUrl(self::HIGHLIGHT_DELETE_ROUTE),
        ];
    }

    // Each series prolonged on the slots, with how many of its drafts to come stand off them
    /**
     * @param list<SocialSlot> $slots
     *
     * @return list<array{series: SocialSeries, off: int}>
     */
    private function seriesRows(array $slots): array
    {
        $rows = [];
        foreach ($slots as $slot) {
            $series = $slot->getSeries();
            if (null !== $series && !isset($rows[(int) $series->getId()])) {
                $rows[(int) $series->getId()] = ['series' => $series, 'off' => $this->relayer->countOffSlot($series, $slots)];
            }
        }

        return array_values($rows);
    }
}
