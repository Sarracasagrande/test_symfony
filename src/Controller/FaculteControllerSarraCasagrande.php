<?php

namespace App\Controller;
use App\Repository\FaculteRepository;
use App\Entity\Faculte;
use Doctrine\ORM\EntityManagerInterface;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;     
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\Persistence\ManagerRegistry;   


final class FaculteControllerSarraCasagrande extends AbstractController
{
    #[Route('/faculte', name: 'app_faculte')]
    public function index(): Response
    {
        return $this->render('faculte/index.html.twig', [
            'controller_name' => 'FaculteControllerSarraCasagrande',
        ]);
    }
    #[Route('/AfficheFaculte', name: 'app_AfficheFaculte')]
    public function AfficheFaculte(FaculteRepository $repository)
    {
        $faculte = $repository->findAll();
        return $this->render('faculte/afficher.html.twig', ['faculte' => $faculte]);
    }

#[Route('/deleteFaculte/{id}', name: 'app_deleteFaculte')]
public function deleteFaculte(FaculteRepository $repository, ManagerRegistry $doctrine,$id){
    $book = $repository->find($id);
    $em=$doctrine->getManager();
    $em->remove($book);
    $em->flush();
    return $this->redirectToRoute('app_AfficheFaculte');

}
    

}
