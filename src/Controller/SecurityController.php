<?php

namespace App\Controller;

use App\Entity\User;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasher;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Serializer\SerializerInterface;
use OpenApi\Attributes as OA;
use PHPUnit\Util\Json;

use function PHPSTORM_META\type;

#[Route('/api', name: 'app_api_')]

final class SecurityController extends AbstractController
{
    public function __construct(private EntityManagerInterface $manager, private SerializerInterface $serializer)
    {
    }
    
    #[Route('/registration', name: 'registration', methods: 'POST')]
    #[OA\Post(
        path: "/api/registration",
        summary: "Créer un nouvel utilisateur",
        description: "Permet à un utilisateur de s'inscrire en fournissant email et MdP",
        tags: ['Authentification'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties:[
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        format: 'email',
                        example: 'user@example.com',
                        description: "adresse mail de l'utilisateur"
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        example: 'motddepasse',
                        description: "Mot de passe de l'utilisateur(sera hashé)."
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Utilisateur créé avec succès.",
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
    public function register(Request $request, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        $user = $this->serializer->deserialize($request->getContent(), User::class, 'json');
        $user->setPassword($passwordHasher->hashPassword($user, $user->getPassword()));
        $user->setCreatedAt(new DateTimeImmutable());

        $this->manager->persist($user);
        $this->manager->flush();
        return new JsonResponse(
            ['user' => $user->getUserIdentifier(), 'apiToken' => $user->getApiToken(), 'roles' => $user->getRoles()],
            Response::HTTP_CREATED
        );
        
    }
    
    #[Route('/login', name: 'login', methods: 'POST')]
    #[OA\Post(
        path: "/api/login",
        summary: "Connecte un utilisateur",
        description: "Permet à un utilisateur de se connecter avec son email et son MdP",
        tags: ['Authentification'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                properties:[
                    new OA\Property(
                        property: 'email',
                        type: 'string',
                        example: 'user@example.com',
                        description: "adresse mail de l'utilisateur"
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        example: 'motddepasse',
                        description: "Mot de passe de l'utilisateur(sera hashé)."
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Connexion réussie, retourne un token",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'message', type: 'string', example: 'Invalid credentials.')
                    ]
                )
             ),
            new OA\Response(
                response: 401,
                description: 'Identifiants invalides.',
                content: new OA\JsonContent(
                    properties:[
                        new OA\Property(property: 'error', type: 'string', example: 'Email déjà utilisé')
                    ]
                )
            )
        ]
    )]
    public function login(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user){
            return new JsonResponse(['message' => 'Missing credentials'], Response::HTTP_UNAUTHORIZED);
        }
        return new JsonResponse(
            ['user' => $user->getUserIdentifier(), 'apiToken' => $user->getApiToken(), 'roles' => $user->getRoles()]);
          
    }

    #[Route('/account', name: 'account', methods: 'GET')]
    public function account(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user){
            return new JsonResponse(['message' => 'Missing credentials'], Response::HTTP_UNAUTHORIZED);
        }

        // Return serialized user details (serializer should be configured to exclude sensitive fields)
        $userJson = $this->serializer->serialize($user, 'json');
        return new JsonResponse($userJson, Response::HTTP_OK, [], true);
    }

    #[Route('/account/edit', name: 'accountEdit', methods: 'PUT')]
    public function accountEdit(#[CurrentUser] ?User $user, Request $request, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        if (null === $user){
            return new JsonResponse(['message' => 'Missing credentials'], Response::HTTP_UNAUTHORIZED);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['email'])) {
            $user->setEmail($data['email']);
        }
        if (isset($data['password'])) {
            $user->setPassword($data['password']);
            $hashedPassword = $passwordHasher->hashPassword($user, $data['password']);
            $user->setPassword($hashedPassword);
        }
        if (isset($data['firstName'])) {
            $user->setFirstName($data['firstName']);
        }
        if (isset($data['lastName'])) {
            $user->setLastName($data['lastName']);
        }
        if (isset($data['guestNumber'])) {
            $user->setGuestNumber($data['guestNumber']);
        }

        $this->manager->flush();

        return new JsonResponse(['message' => 'Account updated successfully'], Response::HTTP_OK);
    }

    #[Route('/account/me', name: 'accountMe', methods: 'GET')]
    public function accountMe(#[CurrentUser] ?User $user): JsonResponse {
        if (null === $user){
            return new JsonResponse(['message' => 'Missing credentials'], Response::HTTP_UNAUTHORIZED);
        }

        $userData = [
            'email' => $user->getEmail(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'guestNumber' => $user->getGuestNumber(),
            'roles' => $user->getRoles(),
            'allergy' => $user->getAllergy(),
];

        return new JsonResponse($userData, Response::HTTP_OK);
    }
}
