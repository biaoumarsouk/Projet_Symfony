<?php

namespace App\Controller;

use App\Entity\Profil;
use App\Repository\ProfilRepository;
use App\Repository\CoeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    
    #[Route('/profils', name: 'profil_index', methods: ['GET'])]
    public function index(
        Request $request,
        ProfilRepository $repo
    ): Response {
        $ville = trim((string) $request->query->get('ville', ''));
        $pseudo = trim((string) $request->query->get('pseudo', ''));

        $profils = $repo->rechercher($ville, $pseudo);

        return $this->render('profil/index.html.twig', [
            'profils' => $profils,
            'ville' => $ville,
            'pseudo' => $pseudo,
        ]);
    }

    #[Route('/profils/{id<\d+>}', name: 'profil_show', methods: ['GET'])]
    public function show(int $id, ProfilRepository $repo,  Request $request, CoeurRepository $coeurRepo): Response
    {
        $profil = $repo->find($id);
        $moi = $this->profilCourant($request, $repo);

        if (!$profil) {
            throw $this->createNotFoundException('Profil introuvable.');
        }
        $envoye = false;
        $recu = false;
        $match = false;

        if ($moi) {
            $envoye = $coeurRepo->findOneBy([
                'emetteur' => $moi,
                'destinataire' => $profil
            ]) !== null;

            $recu = $coeurRepo->findOneBy([
                'emetteur' => $profil,
                'destinataire' => $moi
            ]) !== null;

            $match = $envoye && $recu;
        }
        return $this->render('profil/show.html.twig', [
            'profil' => $profil,
            'profilCourant' => $moi,
            'envoye' => $envoye,
            'recu' => $recu,
            'match' => $match,
        ]);
    }
   
    /*#[Route('/profils/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(
        Request $request,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {
        return $this->render('profil/formulaire.html.twig', [
            'titre' => 'Créer un profil',
            'action' => 'profil_nouveau',
            'parametres' => [],
            'token_id' => 'profil_nouveau',
            'valeurs' => [],
            'erreurs' => [],
        ]);
    }*/

    
    #[Route('/profils/nouveau', name: 'profil_nouveau', methods: ['GET', 'POST'])]
    public function nouveau(
        Request $request,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {

        // Valeurs initiales
        $valeurs = [];
        $erreurs = [];

        // 1. Affichage du formulaire (GET)
        if ($request->isMethod('GET')) {
            return $this->render('profil/formulaire.html.twig', [
                'titre' => 'Créer un profil',
                'valeurs' => [],
                'erreurs' => [],
                'action' => 'profil_nouveau',
                'parametres' => [],
                'token_id' => 'profil_nouveau',
            ]);
        }

        // 2. Vérification du jeton CSRF (POST)
        if (!$this->isCsrfTokenValid(
            'profil_nouveau',
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide');
        }

        // 3. Récupération et nettoyage des champs
        $valeurs = [
            'pseudo' => trim($request->request->get('pseudo', '')),
            'dateNaissance' => trim($request->request->get('dateNaissance', '')),
            'ville' => trim($request->request->get('ville', '')),
            'description' => trim($request->request->get('description', '')),
        ];

        $pseudo = $valeurs['pseudo'];
        $date = $valeurs['dateNaissance'];
        $ville = $valeurs['ville'];
        $description = $valeurs['description'];

        // 4. Vérification du pseudo
        if ($pseudo === '') {
            $erreurs[] = 'Le pseudo est obligatoire.';
        } elseif (mb_strlen($pseudo) > 50) {
            $erreurs[] = 'Le pseudo ne doit pas dépasser 50 caractères.';
        } elseif ($repo->findOneBy(['pseudo' => $pseudo])) {
            $erreurs[] = 'Ce pseudo est déjà utilisé.';
        }

        // 5. Vérification de la ville
        if ($ville === '') {
            $erreurs[] = 'La ville est obligatoire.';
        } elseif (mb_strlen($ville) > 100) {
            $erreurs[] = 'La ville ne doit pas dépasser 100 caractères.';
        }

        // 6. Vérification de la description
        if ($description === '') {
            $erreurs[] = 'La présentation est obligatoire.';
        }

        // 7. Vérification de la date de naissance
        $dateNaissance = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (
            !$dateNaissance ||
            $dateNaissance->format('Y-m-d') !== $date
        ) {
            $erreurs[] = 'La date de naissance est invalide.';
        } else {
            $limite = new \DateTimeImmutable('today -18 years');

            if ($dateNaissance > $limite) {
                $erreurs[] = 'Vous devez avoir au moins 18 ans.';
            }
        }

        // 8. En présence d'erreurs, réafficher le formulaire
        if (count($erreurs) > 0) {
            return $this->render('profil/formulaire.html.twig', [
                'titre' => 'Créer un profil',
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
                'action' => 'profil_nouveau',
                'parametres' => [],
                'token_id' => 'profil_nouveau',
            ]);
        }

        // 9. Création et enregistrement du profil
        $profil = new Profil();
        $profil->setPseudo($pseudo);
        $profil->setDateNaissance($dateNaissance);
        $profil->setVille($ville);
        $profil->setDescription($description);

        $em->persist($profil);
        $em->flush();

        // 10. Message de confirmation et redirection
        $this->addFlash('success', 'Profil enregistré avec succès.');

        return $this->redirectToRoute('profil_show', [
            'id' => $profil->getId(),
        ]);
    }

    #[Route('/profils/{id<\d+>}/modifier', name: 'profil_modifier', methods: ['GET', 'POST'])]
    public function modifier(
        int $id,
        Request $request,
        ProfilRepository $repo,
        EntityManagerInterface $em
    ): Response {
        // 1. Charger le profil existant
        $profil = $repo->find($id);

        if (!$profil) {
            throw $this->createNotFoundException('Profil introuvable.');
        }

        $erreurs = [];

        // 2. Afficher le formulaire en GET
        if ($request->isMethod('GET')) {
            return $this->render('profil/formulaire.html.twig', [
                'titre' => 'Modifier le profil',
                'valeurs' => [
                    'pseudo' => $profil->getPseudo(),
                    'dateNaissance' => $profil->getDateNaissance()->format('Y-m-d'),
                    'ville' => $profil->getVille(),
                    'description' => $profil->getDescription(),
                ],
                'erreurs' => [],
                'action' => 'profil_modifier',
                'parametres' => ['id' => $id],
                'token_id' => 'profil_modifier_' . $id,
            ]);
        }

        // 3. Vérifier le jeton CSRF
        if (!$this->isCsrfTokenValid(
            'profil_modifier_' . $id,
            $request->request->get('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        // 4. Récupérer les valeurs du formulaire
        $valeurs = [
            'pseudo' => trim($request->request->get('pseudo', '')),
            'dateNaissance' => trim($request->request->get('dateNaissance', '')),
            'ville' => trim($request->request->get('ville', '')),
            'description' => trim($request->request->get('description', '')),
        ];

        $pseudo = $valeurs['pseudo'];
        $date = $valeurs['dateNaissance'];
        $ville = $valeurs['ville'];
        $description = $valeurs['description'];

        // 5. Valider le pseudo
        if ($pseudo === '') {
            $erreurs[] = 'Le pseudo est obligatoire.';
        } elseif (mb_strlen($pseudo) > 50) {
            $erreurs[] = 'Le pseudo ne doit pas dépasser 50 caractères.';
        } else {
            $profilExistant = $repo->findOneBy(['pseudo' => $pseudo]);

            if ($profilExistant && $profilExistant->getId() !== $profil->getId()) {
                $erreurs[] = 'Ce pseudo est déjà utilisé.';
            }
        }

        // Valider la ville
        if ($ville === '') {
            $erreurs[] = 'La ville est obligatoire.';
        } elseif (mb_strlen($ville) > 100) {
            $erreurs[] = 'La ville ne doit pas dépasser 100 caractères.';
        }

        // Valider la description
        if ($description === '') {
            $erreurs[] = 'La présentation est obligatoire.';
        }

        // Valider la date de naissance
        $dateNaissance = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (!$dateNaissance || $dateNaissance->format('Y-m-d') !== $date) {
            $erreurs[] = 'La date de naissance est invalide.';
        } else {
            $limite = new \DateTimeImmutable('today -18 years');

            if ($dateNaissance > $limite) {
                $erreurs[] = 'Vous devez avoir au moins 18 ans.';
            }
        }

        // 6. En cas d'erreurs, réafficher le formulaire
        if (count($erreurs) > 0) {
            return $this->render('profil/formulaire.html.twig', [
                'titre' => 'Modifier le profil',
                'valeurs' => $valeurs,
                'erreurs' => $erreurs,
                'action' => 'profil_modifier',
                'parametres' => ['id' => $id],
                'token_id' => 'profil_modifier_' . $id,
            ]);
        }

        // 7. Modifier le profil existant
        $profil->setPseudo($pseudo);
        $profil->setDateNaissance($dateNaissance);
        $profil->setVille($ville);
        $profil->setDescription($description);

        // 8. Enregistrer les modifications
        $em->flush();

        $this->addFlash('success', 'Profil modifié avec succès.');

        return $this->redirectToRoute('profil_show', [
            'id' => $profil->getId(),
        ]);
    }

   
    private function profilCourant(
        Request $request,
        ProfilRepository $repo
    ): ?Profil {
        $id = $request->getSession()->get('profil_id');

        $profil = $id ? $repo->find($id) : null;

        return ($profil && $profil->isActif()) ? $profil : null;
    }

    #[Route('/decouvrir', name: 'profil_decouvrir', methods: ['GET'])]
    public function decouvrir(
        Request $request,
        ProfilRepository $profilRepo,
        CoeurRepository $coeurRepo
    ): Response {
        $moi = $this->profilCourant($request, $profilRepo);

        if (!$moi) {
            return $this->redirectToRoute('demo_connexion');
        }

        // Récupérer les critères de recherche
        $ville = trim($request->query->get('ville', ''));

        $min = trim($request->query->get('ageMin', ''));
        $max = trim($request->query->get('ageMax', ''));

        $ageMin = ctype_digit($min) ? (int) $min : null;
        $ageMax = ctype_digit($max) ? (int) $max : null;

        // Construire la liste des profils à exclure
        $exclus = [$moi->getId()];

        foreach ($coeurRepo->findBy(['emetteur' => $moi]) as $coeur) {
            $exclus[] = $coeur->getDestinataire()->getId();
        }

        // Vérifier la cohérence des âges
        if (
            $ageMin !== null &&
            $ageMax !== null &&
            $ageMin > $ageMax
        ) {
            $this->addFlash('error', 'L’âge minimum ne peut pas dépasser l’âge maximum.');
            $profils = [];
        } else {
            $profils = $profilRepo->decouvrir(
                $exclus,
                $ville,
                $ageMin,
                $ageMax
            );
        }

        return $this->render('profil/decouvrir.html.twig', [
            'profils' => $profils,
            'ville' => $ville,
            'ageMin' => $min,
            'ageMax' => $max,
        ]);
    }

}
