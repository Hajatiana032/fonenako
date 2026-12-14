<?php

namespace App\Controller;

use App\Entity\Property;
use App\Repository\PropertyRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForRentController extends AbstractController
{
    #[Route('/louer', name: 'app_for_rent')]
    public function index(PropertyRepository $propertyRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $properties = $propertyRepository->findBy(['isAvailable' => true, 'propertyCategory' => 'forRent'], ['createdAt' => 'DESC']);
        return $this->render('for_rent/index.html.twig', [
            'properties' => $paginator->paginate($properties, $request->query->get('page', 1), 12),
        ]);
    }

    #[Route('/louer/{slug:property}', 'app_for_rent_show')]
    public function show(Property $property): Response
    {
        return $this->render('for_rent/show.html.twig', [
            'property' => $property
        ]);
    }
}
