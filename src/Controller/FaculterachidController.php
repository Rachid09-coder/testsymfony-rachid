<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\FaculterachidRepository;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Faculterachid;

final class FaculterachidController extends AbstractController
{
    #[Route('/faculterachid', name: 'app_faculterachid')]
    public function index(): Response
    {
        return $this->render('faculterachid/index.html.twig', [
            'controller_name' => 'FaculterachidController',
        ]);
    }
     #[Route('/showfaculte', name: 'app_showfaculte')]
    public function showfaculte(FaculterachidRepository $facrepo): Response
    {
        $a=$facrepo->findAll();
        return $this->render('faculterachid/showfaculte.html.twig', [
            'listfaculte' => $a,
        ]);
    }
    #[Route('/deletefaculte/{id}', name: 'app_deletefaculte')]
    public function deletefaculte($id,ManagerRegistry $m, FaculterachidRepository $faculterepo): Response
    {
        $em=$m->getManager();
        $del=$faculterepo->find($id);
        $em->remove($del);
        $em->flush();

        return $this->redirectToRoute('app_showfaculte');
    }

}
