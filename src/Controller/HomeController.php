<?php

namespace App\Controller;

use App\Repository\ActorRepository;
use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(MovieRepository $movieRepository, ActorRepository $actorRepository): Response
    {
        $movies = $movieRepository->findAll();
        $actors = $actorRepository->findAll();

        return $this->render('home/index.html.twig', [
            'movies' => $movies,
            'actors' => $actors,
        ]);
    }

    #[Route('/search', name: 'app_search')]
    public function search(MovieRepository $movieRepository, Request $request): Response
    {      //dd($request->request->get('keyword')); en POST
        $keyword = $request->query->get('keyword'); //en GET

        if(!empty($keyword)) {
            $movies = $movieRepository->findAllTitleContains($keyword);
        } else {
            $movies = $movieRepository->findAll();
        }

        //dd($movies);

        return $this->render('home/search.html.twig', [
            'movies' => $movies,
        ]);
    }
}
