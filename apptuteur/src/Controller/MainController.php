<?php 
// src/Controller/MainController.php 
namespace App\Controller; 
use Symfony\Component\HttpFoundation\Response; 
use Symfony\Component\Routing\Attribute\Route; 
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class MainController extends AbstractController
{
    #[Route('/bonjour/{nom}', name: 'bonjour', defaults: ['nom' => 'Inconnu'])]
    public function indexbis(string $nom): Response
    {
        return $this->render('main/bonjour.html.twig', [
            'nom' => $nom,
        ]);
    }


    


    /*
    #[Route('/index')]
    public function index(): Response 
    {
        return new Response( '<html><body>Votre première page</body></html>' );
    }


    #[Route('/bonjour/{nom}', 
        name: 'app_bonjour',
        defaults: ['nom' => 'inconnu'],
        requirements: ['nom' => '[A-Za-z]+'],
        methods: ['GET']
        )]
    public function indexbis(string $nom): Response 
    {
        return new Response( 'Bonjour, '.$nom.'!' );
    }


    public function indexter(int $nombre): Response
    {
        return new Response('Le nombre est : ' . $nombre);
    }
    */
}