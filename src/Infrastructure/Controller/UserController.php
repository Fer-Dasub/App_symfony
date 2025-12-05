<?php

namespace App\Infrastructure\Controller;

use App\Application\UseCase\DeleteUser\DeleteUserCommand;
use App\Application\UseCase\DeleteUser\DeleteUserHandler;
use App\Application\UseCase\RegisterUser\RegisterUserCommand;
use App\Application\UseCase\RegisterUser\RegisterUserHandler;
use App\Application\UseCase\UpdateUser\UpdateUserCommand;
use App\Application\UseCase\UpdateUser\UpdateUserHandler;
use App\Domain\Entity\User;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/user')]
class UserController extends AbstractController
{
    #[Route('/list', name: 'api_user_list', methods: ['GET'])]
    public function list(UserRepositoryInterface $userRepository): JsonResponse
    {
        try {
            // Get all users (you can add pagination later if needed)
            $users = $userRepository->findAll();

            $usersData = array_map(function ($user) {
                return [
                    'id' => $user->getId(),
                    'nombre' => $user->getNombre(),
                    'email' => $user->getEmail(),
                    'carrera' => $user->getCarreraAcademica() ? [
                        'id' => $user->getCarreraAcademica()->getId(),
                        'nombre' => $user->getCarreraAcademica()->getNombre()
                    ] : null
                ];
            }, $users);

            return $this->json([
                'status' => 'success',
                'data' => $usersData,
                'count' => count($usersData)
            ]);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Error al obtener usuarios.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/register', name: 'api_user_register', methods: ['POST'])]
    public function register(Request $request, RegisterUserHandler $handler): JsonResponse
    {
        try {
            $nombre = $request->request->get('nombre');
            $email = $request->request->get('email');
            $password = $request->request->get('password');
            $carreraId = (int) $request->request->get('carrera');

            if (!$nombre || !$email || !$password || !$carreraId) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Todos los campos son obligatorios para el registro.'
                ], Response::HTTP_BAD_REQUEST);
            }

            $command = new RegisterUserCommand($nombre, $email, $password, $carreraId);
            $handler->handle($command);

            return $this->json([
                'status' => 'success',
                'message' => '¡Registro exitoso! Ahora puedes iniciar sesión.'
            ], Response::HTTP_CREATED);

        } catch (\DomainException $e) {
            return $this->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], Response::HTTP_CONFLICT);
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Hubo un error durante el registro. Por favor, inténtalo de nuevo.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/update', name: 'api_user_update', methods: ['POST'])]
    public function update(Request $request, UpdateUserHandler $handler): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        try {
            $id = (int) $request->request->get('id');
            $nombre = $request->request->get('nombre');
            $email = $request->request->get('email');

            if (!$id || !$nombre || !$email) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Error: Todos los campos son obligatorios.'
                ], Response::HTTP_BAD_REQUEST);
            }

            /** @var User $currentUser */
            $currentUser = $this->getUser();
            $command = new UpdateUserCommand($id, $nombre, $email, $currentUser->getId());
            $handler->handle($command);

            return $this->json([
                'status' => 'success',
                'message' => 'Usuario actualizado correctamente.'
            ]);

        } catch (\DomainException $e) {
            return $this->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Error al actualizar el usuario.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/delete', name: 'api_user_delete', methods: ['DELETE'])]
    public function delete(Request $request, DeleteUserHandler $handler): JsonResponse
    {
        $this->denyAccessUnlessGranted('ROLE_USER');

        try {
            parse_str($request->getContent(), $deleteVars);
            $id = isset($deleteVars['id']) && is_numeric($deleteVars['id']) ? (int) $deleteVars['id'] : null;

            if ($id === null) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'Petición incorrecta. Se requiere un ID de usuario válido.'
                ], Response::HTTP_BAD_REQUEST);
            }

            /** @var User $currentUser */
            $currentUser = $this->getUser();
            $command = new DeleteUserCommand($id, $currentUser->getId());
            $deletedSelf = $handler->handle($command);

            if ($deletedSelf) {
                // User deleted their own account, invalidate session
                $this->container->get('security.token_storage')->setToken(null);
                $request->getSession()->invalidate();

                return $this->json([
                    'status' => 'success',
                    'message' => 'Tu cuenta ha sido eliminada correctamente. Se ha cerrado la sesión.'
                ]);
            }

            return $this->json([
                'status' => 'success',
                'message' => 'Usuario eliminado correctamente.'
            ]);

        } catch (\DomainException $e) {
            return $this->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Error al eliminar el usuario.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
