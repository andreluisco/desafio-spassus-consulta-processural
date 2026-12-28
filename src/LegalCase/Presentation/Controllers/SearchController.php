<?php

namespace App\LegalCase\Presentation\Controllers;

use App\LegalCase\Domain\ProcessoFilters;
use App\LegalCase\Domain\ProcessoRepository;
use App\LegalCase\Domain\ProcessoSort;
use App\LegalCase\Domain\Situacao;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/', name: 'legal_case_search', methods: ['GET'])]
    public function index(
        Request $request,
        ProcessoRepository $repository
    ): Response {
        $filters = $this->filters($request);

        return $this->render('@LegalCase/search.html.twig', [
            'filters' => $filters,
            'cases' => $repository->search($filters),
            'totals' => $repository->countBySituation($filters),
        ]);
    }

    /**
     * Unknown situations and sorts are ignored
     */
    private function filters(Request $request): ProcessoFilters
    {
        $query = $request->query;

        return new ProcessoFilters(
            number: trim($query->getString('numero')),
            party: trim($query->getString('parte')),
            situation: Situacao::tryFrom(
                $query->getString('situacao')
            ),
            sort: ProcessoSort::tryFrom(
                $query->getString('ordenar')
            ) ?? ProcessoSort::LastMovement,
        );
    }
}
