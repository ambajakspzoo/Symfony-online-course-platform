<?php

namespace App\Controller;

use App\Entity\Instructor;
use App\Repository\InstructorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/instructors')]
final class InstructorController extends AbstractController
{
    #[Route('', name: 'instructors_index')]
    public function index(InstructorRepository $instructorRepository): Response
    {
        return $this->render('instructor/index.html.twig', ['instructors' => $instructorRepository->findBy([], ['name' => 'ASC'])]);
    }

    #[Route('/new', name: 'instructors_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): Response
    {
        $instructor = new Instructor();
        if ($request->isMethod('POST')) {
            $instructor
                ->setName((string) $request->request->get('name'))
                ->setEmail((string) $request->request->get('email'))
                ->setTitle($request->request->get('title') ?: null)
                ->setBio($request->request->get('bio') ?: null);
            if (\count($validator->validate($instructor)) === 0) {
                $em->persist($instructor);
                $em->flush();
                $this->addFlash('success', 'Instructor created.');

                return $this->redirectToRoute('instructors_index');
            }
            $this->addFlash('error', 'Please fix validation errors.');
        }

        return $this->render('instructor/form.html.twig', ['instructor' => $instructor, 'title' => 'New Instructor']);
    }
}
