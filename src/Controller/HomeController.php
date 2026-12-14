<?php

namespace App\Controller;

use App\Repository\PropertyRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly PropertyRepository $propertyRepository,
    ) {}

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'totalUsers' => round(count($this->userRepository->findAll()) / 2),
            'totalProperties' => round(count($this->propertyRepository->findAll()) / 2),
            'latestProperties' => $this->propertyRepository->findByLatest()
        ]);
    }
}
