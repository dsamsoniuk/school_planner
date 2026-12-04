<?php

namespace App\Controller;

use App\Entity\LessonGroup;
use App\Form\LessonGroupFormType;
use App\Repository\LessonGroupRepository;
use App\Repository\MemberRepository;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GroupController extends AbstractController
{
    #[Route('/groups', name: 'app_group')]
    public function index(
        LessonGroupRepository $lessonGroupRepository,
        MemberRepository $memberRepository
    ): Response
    {

        $groups = $lessonGroupRepository->findAll();
        $members = $memberRepository->findAll();

        return $this->render('group/index.html.twig', [
            'groups' => $groups,
            'members' => $members,
        ]);
    }

    #[Route('/group/add', name: 'app_group_add')]
    #[Route('/group/edit/{group}', name: 'app_group_edit')]
    public function add(
        ?LessonGroup $group,
        Request $request,
        EntityManagerInterface $em,
        LoggerInterface $logger
    ): Response
    {
        $isNew = $group == null;

        if ($isNew) {
            $group = new LessonGroup();
        }

        $form = $this->createForm(LessonGroupFormType::class, $group);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em->persist($group);
                $em->flush();

                if ($isNew) {
                    $this->addFlash('success', 'Group added');
                } else {
                    $this->addFlash('success', 'Group updated');
                }
            } catch (Exception $e) {
                $this->addFlash('danger', 'Something goes wrong');
                $logger->error('Add group failed', [
                    'code' => $e->getCode(),
                    'message' => $e->getMessage(),
                    'e' => $e,
                ]);
            }

            return $this->redirectToRoute('app_group');
        }

        return $this->render('group/add.html.twig', [
            'form' => $form,
        ]);
    }
}
