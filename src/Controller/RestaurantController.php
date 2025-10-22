<?php

namespace App\Controller;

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
use OpenApi\Attributes as OA;
use phpDocumentor\Reflection\Types\Integer;

#[Route('api/restaurant', name: 'app_api_restaurant_')]
class RestaurantController extends AbstractController
{
  public function __construct(private EntityManagerInterface $manager, 
                              private RestaurantRepository $repository,
                              private SerializerInterface $serializer,
                              private UrlGeneratorInterface $urlGenerator)
  {
    
  }
    #[Route(name: 'new', methods: 'POST')]
    #[OA\Post(
        path: "/api/restaurant",
        summary: "Créer un nouveau restaurant",
        description: "Permet à un utilisateur connecté de créer un restaurant",
        tags: ['Authentification'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties:[
                    new OA\Property(
                        property: 'id',
                        type: 'integer',
                        format: 'id',
                        example: '14',
                        description: "id du restaurant"
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: "Restaurant'Delicieux",
                        description: "Description du restaurant."
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'text',
                        example: "Restaurant'Delicieux",
                        description: "Description du restaurant."
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Restaurant créé avec succès.",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Utilisateur créé')
                    ]
                )
             ),
            new OA\Response(
                response: 404,
                description: 'Requête invalide (champs manquants ou email déjà utilisée)',
                content: new OA\JsonContent(
                    properties:[
                        new OA\Property(property: 'error', type: 'string', example: 'Email déjà utilisé')
                    ]
                )
            )
        ]
    )]
    public function new(Request $request): JsonResponse
    {

        $restaurant = $this->serializer->deserialize($request->getContent(), Restaurant::class, 'json');
        $restaurant->setCreatedAt(new DateTimeImmutable());

        $this->manager->persist($restaurant);
        $this->manager->flush();

        // A stocker en base

          $responseData = $this->serializer->serialize($restaurant, 'json');
        $location = $this->urlGenerator->generate(
            'app_api_restaurant_show',
            ['id' => $restaurant->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);

    }
    #[Route('/{id}', name: 'show', methods: 'GET')]
    #[OA\Get(
        path: "/api/restaurant/{id}",
        summary: "Affiche un restaurant.",
        tags: ['Authentification'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du restaurant à afficher',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Restaurant trouvé avec succès.",
                content: new OA\JsonContent(
                    type: 'object',
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Restaurant'),
                        new OA\Property(property: 'description', type: 'string', example: 'Un super Resto !'),
                        new OA\Property(property: 'createdAt', type: 'date-time',),
                        new OA\Property(property: 'maxGuest', type: 'integer', example: '50')
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Requête invalide (ID non trouvée)',
            )
        ]
    )]   
    
    public function show(int $id, Request $request): JsonResponse
    {
        // $restaurant = CHERCHER RESTAURANT ID = 1

        $restaurant = $this->repository->findOneBy(['id' => $id]);
       
        if($restaurant) {
            $responseData = $this->serializer->serialize($restaurant, format: 'json');
             return new JsonResponse($responseData, status: Response::HTTP_OK, json: true);
            
        }

        return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
        
    }
    #[Route('/{id}', name: 'edit', methods: 'PUT' )]
    #[OA\Put(
        path: "/api/restaurant/{id}",
        summary: "Modifie un restaurant",
        description: "Permet à un utilisateur connecté de modifier un restaurant",
        tags: ['Authentification'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'ID du restaurant à afficher',
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties:[
                    new OA\Property(
                        property: 'id',
                        type: 'integer',
                        format: 'id',
                        example: '14',
                        description: "id du restaurant"
                    ),
                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        example: "Restaurant'Delicieux",
                        description: "Description du restaurant."
                    ),
                    new OA\Property(
                        property: 'description',
                        type: 'text',
                        example: "Restaurant'Delicieux",
                        description: "Description du restaurant."
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Restaurant modifié avec succès.",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Utilisateur créé')
                    ]
                )
             ),
            new OA\Response(
                response: 404,
                description: 'Requête invalide.',
                content: new OA\JsonContent(
                    properties:[
                        new OA\Property(property: 'error', type: 'string', example: 'Email déjà utilisé')
                    ]
                )
            )
        ]
    )]
    public function edit(int $id, Request $request): JsonResponse
    {

        // $restaurant = CHERCHER RESTAURANT ID = 1

        $restaurant = $this->repository->findOneBy(['id' => $id]);
       
        if($restaurant) {
            $restaurant = $this->serializer->deserialize($request->getContent(), Restaurant::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $restaurant]);
            $restaurant->setUpdatedAt(new DateTimeImmutable());
         }

         $restaurant->setName("Restaurant name updated");
         $this->manager->flush();
         
         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
    
    }
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    #[OA\Delete(
        path: "/api/restaurant/{id}",
        summary: "Supprime un restaurant",
        description: "Permet à un utilisateur connecté de supprimer un restaurant",
        tags: ['Authentification'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties:[
                    new OA\Property(
                        property: 'id',
                        type: 'integer',
                        format: 'id',
                        example: '14',
                        description: "id du restaurant"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 204,
                description: "Restaurant supprimé avec succès.",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Restaurant supprimé')
                    ]
                )
             ),
            new OA\Response(
                response: 404,
                description: 'Requête invalide (champs manquants ou email déjà utilisée)',
                content: new OA\JsonContent(
                    properties:[
                        new OA\Property(property: 'error', type: 'string', example: 'ID invalide')
                    ]
                )
            )
        ]
    )]
    public function delete(int $id, Request $request): JsonResponse
    {
     // $restaurant = CHERCHER RESTAURANT ID = 1

        $restaurant = $this->repository->findOneBy(['id' => $id]);
        if($restaurant) {
           
         $this->manager->remove($restaurant);
         $this->manager->flush();

         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
        }
    return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
    }
}
