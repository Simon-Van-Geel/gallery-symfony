<?php

namespace App\Controller;

use App\Form\ContactType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, MailerInterface $mailer): Response
    {
        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $data = $form->getData();

            $email = (new Email())
                ->from($data['email'])
                ->to('admin@galerie.com')
                ->subject('Contact Galerie : ' . $data['subject'])
                ->text($data['message'])
                ->html('<p><strong>Message de :</strong> ' . $data['name'] . '</p><p>' . nl2br($data['message']) . '</p>'); // Version HTML plus jolie

            $mailer->send($email);
            $this->addFlash('success', 'Votre message a bien été envoyé. Nous vous répondrons sous 24h.');
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('pages/contact.html.twig', [
            'form' => $form,
        ]);
    }
}
