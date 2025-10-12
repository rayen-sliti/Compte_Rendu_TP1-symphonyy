<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtudiantController extends AbstractController
{

//    @Route("/etudiant", name="etudiant")
    #[Route('/etudiant',name:'etudiant')]

    public function index(): Response
    {
        return new Response("hello");
    }
   #[Route('/etudiant/{id}' , name:'affichage_etudiant',requirements: ['id'=> '\d{2}'])]
    public function afficherEtudiant(int $id): Response
    {
       return new Response("hello etudiant is ".$id);
    }
    #[Route('/etudiant/{name}' , name:'affichage_name',requirements: ['name'=> '[a-zA-Z]+'])]

    public function voirNom($name): Response
    {
        return $this->render('etudiant/etudiant.html.twig', [
            'name' => $name,
        ]);
    }


}
