<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Entity\Category;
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

#[Route('api/booking', name: 'app_api_booking_')]
class BookingController extends AbstractController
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

        $booking = $this->serializer->deserialize($request->getContent(), Category::class, 'json');
        $booking->setCreatedAt(new DateTimeImmutable());

        $this->manager->persist($booking);
        $this->manager->flush();

        // A stocker en base

          $responseData = $this->serializer->serialize($booking, 'json');
        $location = $this->urlGenerator->generate(
            'app_api_booking_show',
            ['id' => $booking->getId()],
            UrlGeneratorInterface::ABSOLUTE_URL,
        );

        return new JsonResponse($responseData, Response::HTTP_CREATED, ["Location" => $location], true);

    }
    #[Route('/{id}', name: 'show', methods: 'GET')]
    public function show(int $id, Request $request): JsonResponse
    {
        // $restaurant = CHERCHER RESTAURANT ID = 1

        $booking = $this->repository->findOneBy(['id' => $id]);
       
        if($booking) {
            $responseData = $this->serializer->serialize($booking, format: 'json');
             return new JsonResponse($responseData, status: Response::HTTP_OK, json: true);
            
        }

        return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
        
    }
    #[Route('/{id}', name: 'edit', methods: 'PUT' )]
    public function edit(int $id, Request $request): JsonResponse
    {

        // $restaurant = CHERCHER RESTAURANT ID = 1

        $booking = $this->repository->findOneBy(['id' => $id]);
       
        if($booking) {
            $booking = $this->serializer->deserialize($request->getContent(), Booking::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $booking]);
            $booking->setUpdatedAt(new DateTimeImmutable());
         }

         $booking->setName("New booking created");
         $this->manager->flush();
         
         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
    
    }
    #[Route('/{id}', name: 'delete', methods: 'DELETE')]
    public function delete(int $id, Request $request): JsonResponse
    {
     // $restaurant = CHERCHER RESTAURANT ID = 1

        $booking = $this->repository->findOneBy(['id' => $id]);
        if($booking) {
           
         $this->manager->remove($booking);
         $this->manager->flush();

         return new JsonResponse(data: null, status: Response::HTTP_NO_CONTENT);
        }
    return new JsonResponse(data: null, status: Response::HTTP_NOT_FOUND);
    }
}
