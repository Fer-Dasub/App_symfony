<?php

namespace App\Infrastructure\Controller;

use App\Domain\Entity\User;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(UserRepositoryInterface $userRepository): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        // Get colleagues from the same carrera
        $colleagues = [];
        if ($currentUser->getCarreraAcademica()) {
            $colleagues = $userRepository->findByCarrera(
                $currentUser->getCarreraAcademica()->getId(),
                $currentUser->getId()
            );
        }

        return $this->render('dashboard/index.html.twig', [
            'user' => $currentUser,
            'colleagues' => $colleagues,
        ]);
    }
}
