<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TextInputController extends AbstractController
{
    #[Route('/text/input', name: 'app_text_input')]
    public function index(Request $request): Response
    {

        $form = $this->createForm(TextareaType::class);

        $form->handleRequest($request);
        $submittedText = null;

        if($form->isSubmitted() && $form->isValid()) {
            $submittedText = $form->getData();
        }

        return $this->render('text_input/index.html.twig', [
            'controller_name' => 'TextInputController',
            'form' => $form->createView(),
            'submittedText' => $submittedText,
        ]);
    }
}
