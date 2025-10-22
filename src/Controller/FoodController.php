<?php

namespace App\Controller;

use App\Entity\Food;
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

#[Route('api/food', name: 'app_api_food_')]
class FoodController extends AbstractController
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

        $food = $this->serializer->deserialize($request->getContent(), Food::class, 'json');
        $food->setCreatedAt(new DateTimeImmutable());

        $this->manager->persist($food);
        $this->manager->flush();

        // A stocker en base

          $responseData = $this->serializer->serialize($food, 'json');
        $location = $this->urlGenerator->generate(
            'app_api_food_show',
            ['id' => $food->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);

    }
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id, Request $request): JsonResponse
    {
        // $restaurant = CHERCHER RESTAURANT ID = 1

        $food = $this->repository->findOneBy(['id' => $id]);
       
        if($food) {
            $responseData = $this->serializer->serialize($food, format: 'json');
             return new JsonResponse($responseData, status: Response::HTTP_OK, json: true);
            
        }

        return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
        
    }
    #[Route('/{id}', name: 'edit', methods: 'PUT' )]
    public function edit(int $id, Request $request): JsonResponse
    {

        // $restaurant = CHERCHER RESTAURANT ID = 1

        $food = $this->repository->findOneBy(['id' => $id]);
       
        if($food) {
            $food = $this->serializer->deserialize($request->getContent(), Food::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $food]);
            $food->setUpdatedAt(new DateTimeImmutable());
         }

         $food->setName("Food title updated");
         $this->manager->flush();
         
         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
    
    }
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id, Request $request): JsonResponse
    {
     // $restaurant = CHERCHER RESTAURANT ID = 1

        $food = $this->repository->findOneBy(['id' => $id]);
        if($food) {
           
         $this->manager->remove($food);
         $this->manager->flush();

         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
        }
    return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
    }
}