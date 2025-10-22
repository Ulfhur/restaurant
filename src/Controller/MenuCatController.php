<?php

namespace App\Controller;

use App\Entity\MenuCategory;
use App\Entity\Restaurant;
use App\Repository\RestaurantRepository;
use DateTimeImmutable;
use Doctrine\Migrations\Tools\Console\Command\StatusCommand;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Constraints\Json;

#[Route('api/menucategory', name: 'app_api_menucategory_')]
class MenuCatController extends AbstractController
{
  public function __construct(private EntityManagerInterface $manager, 
                              private RestaurantRepository $repository,
                              private SerializerInterface $serializer,
                              private UrlGeneratorInterface $urlGenerator)
  {
    
  }
    #[Route(name: 'new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {

        $menuCat = $this->serializer->deserialize($request->getContent(), MenuCategory::class, 'json');
        $menuCat->setCreatedAt(new DateTimeImmutable());

        $this->manager->persist($menuCat);
        $this->manager->flush();

        // A stocker en base

          $responseData = $this->serializer->serialize($menuCat, 'json');
        $location = $this->urlGenerator->generate(
            'app_api_menucategory_show',
            ['id' => $menuCat->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);

    }
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id, Request $request): JsonResponse
    {
        // $restaurant = CHERCHER RESTAURANT ID = 1

        $menuCat = $this->repository->findOneBy(['id' => $id]);
       
        if($menuCat) {
            $responseData = $this->serializer->serialize($menuCat, format: 'json');
             return new JsonResponse($responseData, status: Response::HTTP_OK, json: true);
            
        }

        return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
        
    }
    #[Route('/{id}', name: 'edit', methods: 'PUT' )]
    public function edit(int $id, Request $request): JsonResponse
    {

        // $restaurant = CHERCHER RESTAURANT ID = 1

        $menuCat = $this->repository->findOneBy(['id' => $id]);
       
        if($menuCat) {
            $menuCat = $this->serializer->deserialize($request->getContent(), MenuCategory::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $menuCat]);
            $menuCat->setUpdatedAt(new DateTimeImmutable());
         }

         $menuCat->setName("Menu Category name updated");
         $this->manager->flush();
         
         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
    
    }
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id, Request $request): JsonResponse
    {
     // $restaurant = CHERCHER RESTAURANT ID = 1

        $menuCat = $this->repository->findOneBy(['id' => $id]);
        if($menuCat) {
           
         $this->manager->remove($menuCat);
         $this->manager->flush();

         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
        }
    return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
    }
}
