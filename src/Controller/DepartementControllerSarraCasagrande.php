<?php

namespace App\Controller;
use App\Repository\DepartementRepository;
use App\Entity\Departement;
use App\Form\DepartementType;

use Doctrine\ORM\EntityManagerInterface;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;     
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;   


final class DepartementControllerSarraCasagrande extends AbstractController
{
    #[Route('/departement', name: 'app_departement')]
    public function index(): Response
    {
        return $this->render('departement/index.html.twig', [
            'controller_name' => 'DepartementControllerSarraCasagrande',
        ]);
    }
    #[Route('/AfficheDepartement', name: 'app_AfficheDepartement')]
    public function AfficheDepartement(DepartementRepository $repository)
    {
        $departement = $repository->findAll();
        return $this->render('departement/afficher.html.twig', ['departement' => $departement]);
    }

     #[Route('/AddDepartement', name: 'app_AddDepartement')]
     public function AddDepartement(Request $request, ManagerRegistry $doctrine){
        $departement = new Departement();
        $form =$this->createForm(DepartementType::class,$departement);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em=$doctrine->getManager();
            $em->persist($departement);
            $em->flush();
            return $this->redirectToRoute('app_AfficheDepartement');
        }
        return $this->render('departement/addd.html.twig',['add'=>$form->createView()]);
     }

      

}
    


