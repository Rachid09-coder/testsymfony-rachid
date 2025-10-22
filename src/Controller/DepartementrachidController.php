<?php

namespace App\Controller;

use App\Entity\Departementrachid;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\DepartementrachidType;
use App\Repository\DepartementrachidRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;



final class DepartementrachidController extends AbstractController
{
    #[Route('/departementrachid', name: 'app_departementrachid')]
    public function index(): Response
    {
        return $this->render('departementrachid/index.html.twig', [
            'controller_name' => 'DepartementrachidController',
        ]);
    }
    
    #[Route('/showdepartement', name: 'app_showdepartement')]
    public function showauthors(DepartementrachidRepository $deprepo): Response
    {
        $a=$deprepo->findAll();
        return $this->render('departementrachid/showdepartement.html.twig', [
            'listdep' => $a,
        ]);
    }

    #[Route('/addformdep', name: 'app_addformdep')]
    public function addformdep(Request $req, ManagerRegistry $m, DepartementrachidRepository $deprepo): Response
    {
        $em=$m->getManager();
        $departement=new Departementrachid();
        $form=$this->createForm( DepartementrachidType::class,$departement);
        $form->handleRequest($req);
        if ($form->isSubmitted() && $form->isValid()) {
        $em->persist($departement);
        $em->flush();
        return $this->redirectToRoute('app_showdepartement');
        }
        return $this->render('departementrachid/addformdep.html.twig', [
            'f' => $form,
        ]);
    }

    #[Route('/detaildepartement/{id}', name: 'app_detaildepartement')]
    public function departementDetails(int $id, DepartementrachidRepository $deprepo): Response
    {

        
        
        
        return $this->render('departementrachid/showdetails.html.twig', [
            'dep' => $deprepo->find($id), 
            'id'=>$id,
        ]);
    }
}
