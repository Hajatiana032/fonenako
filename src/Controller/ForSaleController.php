<?php

namespace App\Controller;

use App\Entity\Property;
use App\Repository\PropertyRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ForSaleController extends AbstractController
{
    #[Route('/acheter', name: 'app_for_sale')]
    public function index(PropertyRepository $propertyRepository, PaginatorInterface $paginator, Request $request): Response
    {
        $query =  $propertyRepository->findBy(['isAvailable' => true, 'propertyCategory' => 'forSale'], ['createdAt' => 'DESC']);
        return $this->render('for_sale/index.html.twig', [
            'properties' => $paginator->paginate($query, $request->query->get('page', 1), 12)
        ]);
    }

    #[Route('/acheter/{slug:property}', 'app_for_sale_show')]
    public function show(Property $property): Response
    {
        return $this->render('for_sale/show.html.twig', [
            'property' => $property
        ]);
    }
}
