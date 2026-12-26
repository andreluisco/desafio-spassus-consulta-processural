<?php

namespace App\LegalCase\Presentation\Controllers;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchController extends AbstractController
{
    #[Route('/', name: 'legal_case_search', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('@LegalCase/search.html.twig');
    }
}


