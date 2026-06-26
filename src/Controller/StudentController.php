<?php

namespace App\Controller;

use App\Entity\Student;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/students')]
final class StudentController extends AbstractController
{
    #[Route('', name: 'students_index')]
    public function index(StudentRepository $studentRepository): Response
    {
        return $this->render('student/index.html.twig', ['students' => $studentRepository->findAllOrdered()]);
    }

    #[Route('/new', name: 'students_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, ValidatorInterface $validator): Response
    {
        $student = new Student();
        if ($request->isMethod('POST')) {
            $student->setName((string) $request->request->get('name'))->setEmail((string) $request->request->get('email'));
            if (\count($validator->validate($student)) === 0) {
                $em->persist($student);
                $em->flush();
                $this->addFlash('success', 'Student created.');

                return $this->redirectToRoute('students_index');
            }
            $this->addFlash('error', 'Please fix validation errors.');
        }

        return $this->render('student/form.html.twig', ['student' => $student, 'title' => 'New Student']);
    }
}
