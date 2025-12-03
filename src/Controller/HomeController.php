<?php

namespace App\Controller;

use App\Entity\Painting;
use App\Repository\PaintingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Comment;
use App\Form\CommentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Knp\Component\Pager\PaginatorInterface;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PaintingRepository $paintingRepository): Response
    {
        $paintings = $paintingRepository->findBy(
            ['published' => true],
            ['created' => 'DESC'],
            3
        );
        return $this->render('pages/home.html.twig', [
            'paintings' => $paintings,
        ]);
    }

    #[Route('/gallery', name: 'app_gallery')]
    public function gallery(
        PaintingRepository $paintingRepository,
        PaginatorInterface $paginator,
        Request $request
    ): Response
    {
        $query = $paintingRepository->findBy(['published' => true], ['created' => 'DESC']);
        $paintings = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            6
        );
        return $this->render('pages/gallery.html.twig', [
            'paintings' => $paintings,
        ]);
    }

    #[Route('/gallery/{id}', name: 'app_painting_show')]
    public function show(Painting $painting, Request $request, EntityManagerInterface $em): Response
    {
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->getUser()) {
            $comment->setCreatedAt(new \DateTimeImmutable());
            $comment->setPainting($painting);
            $comment->setIsPublished(true);
            $comment->setUser($this->getUser());

            $em->persist($comment);
            $em->flush();

            $this->addFlash('success', 'Merci pour votre commentaire !');

            return $this->redirectToRoute('app_painting_show', ['id' => $painting->getId()]);
        }

        return $this->render('pages/show.html.twig', [
            'painting' => $painting,
            'commentForm' => $form->createView(),
        ]);
    }

    #[Route('/about', name: 'app_about')]
    public function about(): Response
    {
        return $this->render('pages/about.html.twig');
    }

    #[Route('/team', name: 'app_team')]
    public function team(): Response
    {
        return $this->render('pages/team.html.twig');
    }
}
