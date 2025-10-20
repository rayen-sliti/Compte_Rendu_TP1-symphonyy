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


    #[Route('/list' , name:'liste')]

    public function listEtudiant()
    {
        $etudiants= array("ali", "Med");
        $modules =array(
            array(
                "nom"=>"symfony",
                "id"=>1,
                "enseignants"=>"Ali",
                "nbrHeures"=>42,
                "date"=>"12-12-2021"
            ),
            array(
                "nom"=>"JEE",
                "id"=>2,
                "enseignants"=>"Med",
                "nbrHeures"=>31,
                "date"=>"12-10-2021"
             ),
            array(
                "nom"=>"BD",
                "id"=>3,
                "enseignants"=>"Ali",
                "nbrHeures"=>42,
                "date"=>"12-10-2021"
            )
    );

        return $this->render('etudiant/list.html.twig', array('etudiants' => $etudiants,'listeModules'=>$modules));
    }
    #[Route('/affectation',name:'Affectation')]
    public function affecter()
    {
        return $this->render('etudiant/affecter.html.twig');
    }
    #[Route('/indexFils',name:'index_fils')]
    public function indexFils()
    {
        return $this->forward('App\\Controller\\EtudiantController::listEtudiant');
    }

}
