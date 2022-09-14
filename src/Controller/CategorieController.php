<?php

namespace App\Controller;

use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CategorieController extends AbstractController
{
    /**
     * @Route("/categories", name="categories", methods= {"GET"})
     */
    public function listeCategories(CategorieRepository $repo ): Response
    {
        $categories =$repo->findAll();
        return $this->render('categories/listeCategories.html.twig', [
            'lesCategories' => $categories
        ]);
    }
}
