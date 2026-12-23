<?php
 // src/Controller/FormController.php 
 namespace App\Controller; 
 use Symfony\Component\HttpFoundation\Request; 
 use Symfony\Component\HttpFoundation\Response; 
 use Symfony\Component\Routing\Attribute\Route; 

 class FormController 
 { 

    private const COMPETENCES = [
        'web' => 'Développement web',
        'java' => 'Java',
        'devops' => 'DevOps',
        'cyber' => 'Cybersécurité',
        'data' => 'Data / IA',
    ];

    private const SECTEURS = [
        'banque_assurance' => 'Banque / Assurance',
        'industrie' => 'Industrie',
        'sante' => 'Santé',
        'Services numeriques' => 'Services numériques',
        'administration' => 'Administration',
    ];

    private const CIVILITES = [
        'M' => 'M.',
        'Mme' => 'Mme',
    ];

    private const LANGUES = [
        'fr' => 'Français',
        'en' => 'Anglais',
    ];
    private function formulaire(array $valeurs = [], array $erreurs = []): string
    {
        $html = '<!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Nouveau tuteur</title>
        </head>
        <body>
            <h1>Inscription d\'un tuteur</h1>';

        // Affichage des erreurs
        foreach ($erreurs as $erreur) {
            $html .= '<p style="color:red">' .
                htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') .
                '</p>';
        }

        // Récupération et sécurisation des valeurs
        $nom = htmlspecialchars($valeurs['nom'] ?? '', ENT_QUOTES, 'UTF-8');
        $prenom = htmlspecialchars($valeurs['prenom'] ?? '', ENT_QUOTES, 'UTF-8');
        $email = htmlspecialchars($valeurs['email'] ?? '', ENT_QUOTES, 'UTF-8');
        $commentaire = htmlspecialchars($valeurs['commentaire'] ?? '', ENT_QUOTES, 'UTF-8');

        $html .= "
        <form action='/tuteur/enregistrer' method='post'>

            <label>Nom :
                <input type='text' name='nom' value='$nom' required>
            </label><br>

            <label>Prénom :
                <input type='text' name='prenom' value='$prenom' required>
            </label><br>

            <label>Email :
                <input type='email' name='email' value='$email' required>
            </label><br>";

        // Boutons radio : civilité
        foreach (self::CIVILITES as $code => $libelle) {
            $checked = (($valeurs['civilite'] ?? '') === $code) ? 'checked' : '';

            $html .= "
            <input type='radio' name='civilite' value='$code' $checked>
            $libelle ";
        }

        $html .= "<br><label>Secteur d'activité :</label>
        <select name='secteur'>";

        // Liste déroulante : secteur
        foreach (self::SECTEURS as $code => $libelle) {
            $selected = (($valeurs['secteur'] ?? '') === $code) ? 'selected' : '';

            $html .= "<option value='$code' $selected>$libelle</option>";
        }

        $html .= "</select><br><p>Domaines de compétence :</p>";

        // Cases à cocher : compétences
        foreach (self::COMPETENCES as $code => $libelle) {
            $coche = in_array(
                $code,
                $valeurs['competences'] ?? [],
                true
            ) ? 'checked' : '';

            $html .= "
            <label>
                <input type='checkbox' name='competences[]'
                value='$code' $coche>
                $libelle
            </label><br>";
        }

        // Langues
        $html .= "<label>Langues :</label>
        <select name='langues[]' multiple size='2'>";

        foreach (self::LANGUES as $code => $libelle) {
            $selected = in_array(
                $code,
                $valeurs['langues'] ?? [],
                true
            ) ? 'selected' : '';

            $html .= "<option value='$code' $selected>$libelle</option>";
        }

        $nombre = htmlspecialchars($valeurs['nombre'] ?? '', ENT_QUOTES, 'UTF-8');
        $date = htmlspecialchars($valeurs['date'] ?? '', ENT_QUOTES, 'UTF-8');

        $html .= "
            </select><br>

            <label>Nombre maximum de stagiaires :</label>
            <input type='number' name='nombre' min='1' max='5' value='$nombre'><br>

            <label>Disponible à partir du :</label>
            <input type='date' name='date' value='$date'><br>

            <label>Commentaire :</label>
            <textarea name='commentaire'>$commentaire</textarea><br>

            <button type='submit'>Enregistrer</button>
        </form>
        </body>
        </html>";

        return $html;
    }

    #[Route('/tuteur/nouveau', methods: ['GET'])]
    public function nouveau(): Response
    {
        return new Response($this->formulaire());
    }

    #[Route('/tuteur/enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        // 1. Récupération des données
        $valeurs = $request->request->all();

        $nom = $valeurs['nom'] ?? '';
        $prenom = $valeurs['prenom'] ?? '';
        $email = $valeurs['email'] ?? '';
        $civilite = $valeurs['civilite'] ?? '';
        $secteur = $valeurs['secteur'] ?? '';
        $competences = $valeurs['competences'] ?? [];
        $langues = $valeurs['langues'] ?? [];
        $nombre = $valeurs['nombre'] ?? '';
        $date = $valeurs['date'] ?? '';
        $commentaire = $valeurs['commentaire'] ?? '';

        // 2. Initialisation du tableau des erreurs
        $erreurs = [];

        // 3. Vérification du nom et du prénom
        if (trim($nom) === '') {
            $erreurs[] = "Le nom est obligatoire.";
        }

        if (trim($prenom) === '') {
            $erreurs[] = "Le prénom est obligatoire.";
        }

        // 4. Vérification de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email est invalide.";
        }

        // 5. Vérification de la civilité
        if (!in_array($civilite, ['M', 'Mme'], true)) {
            $erreurs[] = "Civilité invalide.";
        }

        // 6. Vérification du secteur
        if (!array_key_exists($secteur, self::SECTEURS)) {
            $erreurs[] = "Secteur invalide.";
        }

        // 7. Vérification des compétences
        if (!is_array($competences) || empty($competences)) {
            $erreurs[] = "Choisissez au moins une compétence.";
        } else {
            foreach ($competences as $competence) {
                if (!is_string($competence) ||
                    !array_key_exists($competence, self::COMPETENCES)) {
                    $erreurs[] = "Une compétence est invalide.";
                    break;
                }
            }
        }

        // 8. Vérification du nombre
        if (filter_var($nombre, FILTER_VALIDATE_INT) === false ||
            (int)$nombre < 1 || (int)$nombre > 5) {
            $erreurs[] = "Le nombre doit être un entier entre 1 et 5.";
        }

        // 9. En cas d'erreurs : réafficher le formulaire
        if (!empty($erreurs)) {
            return new Response(
                $this->formulaire($valeurs, $erreurs)
            );
        }

        // 10. Si tout est valide : afficher un récapitulatif
        $html = '<h1>Tuteur enregistré</h1>';
        $html .= '<table border="1" cellpadding="8">';

        $html .= '<tr><td>Nom</td><td>' .
            htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '<tr><td>Prénom</td><td>' .
            htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '<tr><td>Email</td><td>' .
            htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '<tr><td>Civilité</td><td>' .
            htmlspecialchars(self::CIVILITES[$civilite], ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '<tr><td>Secteur</td><td>' .
            htmlspecialchars(self::SECTEURS[$secteur], ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $libelles = [];

        foreach ($competences as $code) {
            $libelles[] = self::COMPETENCES[$code];
        }

        $html .= '<tr><td>Compétences</td><td>' .
            htmlspecialchars(implode(', ', $libelles), ENT_QUOTES, 'UTF-8') .
            '</td></tr>';

        $html .= '<tr><td>Nombre de stagiaires</td><td>' .
            (int)$nombre . '</td></tr>';

        $html .= '<tr><td>Date de disponibilité</td><td>' .
            htmlspecialchars($date, ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '<tr><td>Commentaire</td><td>' .
            htmlspecialchars($commentaire, ENT_QUOTES, 'UTF-8') . '</td></tr>';

        $html .= '</table>';

        return new Response($html);
    }


    #[Route('/search_tuteur', methods: ['GET'])]
    public function rechercher(): Response
    {
        $html = '<!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Recherche de tuteurs</title>
        </head>
        <body>
            <h1>Rechercher un tuteur</h1>

            <form action="/search_tuteur/verify" method="POST">

                <label>Nom :</label>
                <input type="text" name="nom"><br>

                <p>Compétences :</p>';

        foreach (self::COMPETENCES as $code => $libelle) {
            $html .= "
                <label>
                    <input type='checkbox' name='competences[]'
                    value='$code'>
                    $libelle
                </label><br>";
        }

        $html .= "
                <p>Langues :</p>
                <select name='langues[]' multiple size='2'>";

        foreach (self::LANGUES as $code => $libelle) {
            $html .= "
                    <option value='$code'>$libelle</option>";
        }

        $html .= "
                </select><br>
                <button type='submit'>Rechercher</button>
            </form>
        </body>
        </html>";

        return new Response($html);
    }


    #[Route('/search_tuteur/verify', methods: ['POST'])]
    public function verify(Request $request): Response
    {
        // 1. Tableau des tuteurs
        $tuteurs = [
            [
                'nom' => 'Johnson',
                'prenom' => 'Paul',
                'competences' => ['java', 'devops'],
                'langues' => ['fr', 'en']
            ],
            [
                'nom' => 'Walberg',
                'prenom' => 'Mark',
                'competences' => ['web', 'cyber'],
                'langues' => ['en']
            ],
            [
                'nom' => 'Le Gall',
                'prenom' => 'Maëlle',
                'competences' => ['data', 'java', 'cyber'],
                'langues' => ['fr', 'br', 'en']
            ],
        ];

        // 2. Récupération des critères
        $nom = trim($request->request->get('nom', ''));

        $competences = $request->request->all('competences');

        $langues = $request->request->all('langues');

        // 3. Initialisation des résultats
        $resultats = [];

        // 4. Parcours des tuteurs
        foreach ($tuteurs as $tuteur) {

            // Vérification du nom
            if ($nom !== '' &&
                stripos($tuteur['nom'], $nom) === false) {
                continue;
            }

            // Vérification des compétences
            if (!empty(array_diff(
                $competences,
                $tuteur['competences']
            ))) {
                continue;
            }

            // Vérification des langues
            if (!empty($langues) &&
                empty(array_intersect(
                    $langues,
                    $tuteur['langues']
                ))) {
                continue;
            }

            // Si tous les critères sont respectés
            $resultats[] = $tuteur;
        }

        // 5. Affichage des résultats
        $html = '<h1>Résultats de la recherche</h1>';

        if (empty($resultats)) {
            $html .= '<p>Aucun tuteur ne correspond à votre recherche.</p>';
        } else {
            $html .= '<table border="1" cellpadding="8">
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Compétences</th>
                    <th>Langues</th>
                </tr>';

            foreach ($resultats as $tuteur) {
                $html .= '<tr>
                    <td>' . htmlspecialchars($tuteur['nom']) . '</td>
                    <td>' . htmlspecialchars($tuteur['prenom']) . '</td>
                    <td>' . htmlspecialchars(implode(', ', $tuteur['competences'])) . '</td>
                    <td>' . htmlspecialchars(implode(', ', $tuteur['langues'])) . '</td>
                </tr>';
            }

            $html .= '</table>';
        }

        return new Response($html);
    }
/*
    #[Route('/tuteur/nouveau', methods: ['GET'])] 
    public function nouveau(): Response 
    {
        $html=<<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head><meta charset="UTF-8"><title>Nouveau tuteur</title></head>
            <body> 
                <h1>Inscription d'un tuteur</h1> 
                <form action="/tuteur/enregistrer" method="post"> 
                    <label>Nom : <input type="text" name="nom" required></label><br> 
                    <label>Prénom : <input type="text" name="prenom" required></label><br> 
                    <label>Email : <input type="email" name="email" required></label><br> 
                    <input type="radio" name="civilite" value="M" id="civ-m"> 
                    <label for="civ-m">M.</label> 
                    <input type="radio" name="civilite" value="Mme" id="civ-mme"> 
                    <label for="civ-mme">Mme</label><br>                  
                    <label for="secteur">Secteur d'activité de l'entreprise :</label>
                    <select name="secteur" id="secteur">
                        <option value="banque_assurance">Banque / Assurance</option>
                        <option value="industrie">Industrie</option>
                        <option value="sante">Santé</option>
                        <option value="Services numeriques">Services numériques</option>
                        <option value="administration">Administration</option>
                    </select>
                    <br>                
                    <p>Domaines de compétence :</p>
                    <input type="checkbox" name="competences[]" value="web" id="web">
                    <label for="web">Web</label><br>
                    <input type="checkbox" name="competences[]" value="java" id="java">
                    <label for="java">Java</label><br>
                    <input type="checkbox" name="competences[]" value="devops" id="devops">
                    <label for="devops">DevOps</label><br>
                    <input type="checkbox" name="competences[]" value="cyber" id="cyber">
                    <label for="cyber">Cybersécurité</label><br>
                    <input type="checkbox" name="competences[]" value="data" id="data">
                    <label for="data">Data</label><br>
                    <select name="langues[]" multiple size="5"> 
                        <option value="fr">Français</option> 
                        <option value="en">Anglais</option> 
                    </select>           
                    <label for="nombre">Nombre maximum de stagiaires :</label>
                    <input type="number" name="nombre" id="nombre" min="1" max="5">
                    <br>

                    <label for="date">Disponible à partir du :</label>
                    <input type="date" name="date" id="date">
                    <br>

                    <label for="commentaire">Commentaire :</label>
                    <textarea name="commentaire" id="commentaire"></textarea>
                    <br>
                    <button type="submit">Enregistrer</button> 
                </form> 
            </body> 
        </html>
        HTML;

        return new Response($html);
    }

*/
/*
    #[Route('/tuteur/enregistrer',
     methods: ['POST']
     )]
    public function enregistrer(Request $request): Response
    {
        $nom = $request->request->get('nom','');
        $prenom = $request->request->get('prenom','');
        $email = $request->request->get('email','');
        $civilite = $request->request->get('civilite','');
        $secteur = $request->request->get('secteur','');
        $competences = $request->request->all('competences');
        $langues = $request->request->all('langues');
        $nombre = $request->request->get('nombre', '');
        $date = $request->request->get('date', '');
        $commentaire = $request->request->get('commentaire', '');

        $nom = htmlspecialchars($nom, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $prenom = htmlspecialchars($prenom, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $email = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $civilite = htmlspecialchars($civilite, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $nombre = htmlspecialchars($nombre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $date = htmlspecialchars($date, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $commentaire = htmlspecialchars($commentaire, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Ici, vous pouvez ajouter la logique pour enregistrer le tuteur dans la base de données
        $erreurs = [];

        // Nom et prénom
        if (trim($nom) === '') {
            $erreurs[] = "Le nom est obligatoire.";
        }

        if (trim($prenom) === '') {
            $erreurs[] = "Le prénom est obligatoire.";
        }

        // Email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email est invalide.";
        }

        // Civilité
        if (!in_array($civilite, ['M', 'Mme'], true)) {
            $erreurs[] = "Civilité invalide.";
        }

        // Secteur
        $secteurs = [
            'banque_assurance',
            'industrie',
            'sante',
            'Services numeriques',
            'administration'
        ];

        if (!in_array($secteur, $secteurs, true)) {
            $erreurs[] = "Secteur invalide.";
        }

        // Compétences
        $competencesAutorisees = [
            'web', 'java', 'devops', 'cyber', 'data'
        ];

        if (empty($competences)) {
            $erreurs[] = "Choisissez au moins une compétence.";
        }

        foreach ($competences as $competence) {
            if (!in_array($competence, $competencesAutorisees, true)) {
                $erreurs[] = "Une compétence reçue est invalide.";
                break;
            }
        }

        // Commentaire
        if(trim($commentaire==='')){
            $erreurs[]= "Le commentaire est obligatoire.";
        }

        // Nombre de stagiaires
        if (filter_var($nombre, FILTER_VALIDATE_INT) === false ||
            (int)$nombre < 1 || (int)$nombre > 5) {
            $erreurs[] = "Le nombre doit être un entier entre 1 et 5.";
        }
        $html = '<h2>Domaines de compétence</h2><ul>';

        foreach ($competences as $competence) {
            $html .= '<li>' .
                htmlspecialchars($competence, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
                '</li>';
        }

        $html .= '</ul><br>';

        $html1 = '<h2>Langues</h2><ul>';

        foreach ($langues as $langue) {
            $html1 .= '<li>' .
                htmlspecialchars($langue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
                '</li>';
        }

        $html1 .= '</ul>';
        if (!empty($erreurs)) {
            return new Response('<pre>' . print_r($erreurs, true) . '</pre>');
        }else {
            // Ici, vous pouvez ajouter la logique pour enregistrer le tuteur dans la base de données
            return new Response("Tuteur enregistré : $prenom $nom, Email : $email, Civilité : $civilite, Secteur : $secteur, $html,$html1");
        }
    }

*/
/*
   
    #[Route('/tuteur/enregistrer', methods: ['POST'])]
    public function enregistrer(Request $request): Response
    {
        $nombre = $request->request->get('nombre', '');
        $entier = (int)$nombre;
        ob_start();
        var_dump($entier);
        $resultat = ob_get_clean();

        return new Response('<pre>' . $resultat . '</pre>');
    }

   */ 
 }