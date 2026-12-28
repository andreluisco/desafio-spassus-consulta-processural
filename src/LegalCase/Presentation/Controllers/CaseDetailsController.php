<?php

namespace App\LegalCase\Presentation\Controllers;

use App\LegalCase\Domain\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Only the HTML of the drawer, not a whole page
 */
final class CaseDetailsController extends AbstractController
{
    #[Route(
        '/processos/{number}',
        name: 'legal_case_details',
        methods: ['GET'],
    )]
    public function show(
        string $number,
        ProcessoRepository $repository
    ): Response {
        $case = $repository->findByNumber($number);

        if ($case === null) {
            throw $this->createNotFoundException();
        }

        return $this->render('@LegalCase/case-details.html.twig', [
            'case' => $case,
        ]);
    }
}
