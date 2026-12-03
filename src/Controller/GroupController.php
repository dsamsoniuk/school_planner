<?php

namespace App\Controller;

use App\Repository\LessonGroupRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GroupController extends AbstractController
{
    #[Route('/groups', name: 'app_group')]
    public function index(
        LessonGroupRepository $lessonGroupRepository
    ): Response
    {

        $groups = $lessonGroupRepository->findAll();

        return $this->render('group/index.html.twig', [
            'groups' => $groups,
        ]);
    }
}
