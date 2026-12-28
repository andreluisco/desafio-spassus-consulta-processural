<?php

namespace App\LegalCase\Presentation\Controllers;

use App\LegalCase\Domain\ProcessoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The star saves the case numbers in the "favoritos"
 * cookie: "number_number_number"
 */
final class FavoritesController extends AbstractController
{
    #[Route(
        '/favoritos',
        name: 'legal_case_favorites',
        methods: ['GET'],
    )]
    public function index(
        Request $request,
        ProcessoRepository $repository
    ): Response {
        $numbers = explode(
            '_',
            $request->cookies->getString('favoritos')
        );

        return $this->render('@LegalCase/favorites.html.twig', [
            'cases' => $repository->findByNumbers($numbers),
        ]);
    }
}
