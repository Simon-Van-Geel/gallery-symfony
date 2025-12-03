<?php

namespace App\Controller\Admin;

use App\Entity\Painting;
use App\Form\PaintingType;
use App\Repository\PaintingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin', name: 'admin_')]
class PaintingController extends AbstractController
{
    #[Route('/', name: 'painting_index')]
    public function index(PaintingRepository $paintingRepository): Response
    {
        return $this->render('admin/painting/index.html.twig', [
            'paintings' => $paintingRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'painting_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $painting = new Painting();
        $form = $this->createForm(PaintingType::class, $painting);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($painting);
            $entityManager->flush();

            $this->addFlash('success', 'Le tableau a bien été ajouté !');

            return $this->redirectToRoute('admin_painting_index');
        }

        return $this->render('admin/painting/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'painting_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Painting $painting, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(PaintingType::class, $painting);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le tableau a bien été modifié !');

            return $this->redirectToRoute('admin_painting_index');
        }

        return $this->render('admin/painting/edit.html.twig', [
            'painting' => $painting,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'painting_delete', methods: ['POST'])]
    public function delete(Request $request, Painting $painting, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$painting->getId(), $request->request->get('_token'))) {
            $entityManager->remove($painting);
            $entityManager->flush();

            $this->addFlash('success', 'Le tableau a été supprimé.');
        }

        return $this->redirectToRoute('admin_painting_index');
    }
}
