<?php

namespace App\Controller\Admin;

use App\Entity\Comment;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/comments', name: 'admin_comment_')]
class CommentController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(CommentRepository $repo): Response
    {
        return $this->render('admin/comment/index.html.twig', [
            'comments' => $repo->findBy([], ['createdAt' => 'DESC'])
        ]);
    }

    #[Route('/{id}/toggle', name: 'toggle')]
    public function toggle(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setIsPublished(!$comment->isPublished());
        $em->flush();

        $this->addFlash('success', 'Statut du commentaire modifié.');
        return $this->redirectToRoute('admin_comment_index');
    }
}
