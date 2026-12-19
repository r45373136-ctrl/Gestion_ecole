<?php 


$etudiants =[
    [
        "nom" => "Abdoul",
        "prenom" => "Deme",
        "email" => "abdoul@gmail.com",
        "filiere" => "Génie Logiciel",
        "niveau" => "Licence 1",
        "classe" => "GL-L1-A"
    ],
    [
        "nom" => "Fatou",
        "prenom" => "Ndiaye",
        "email" => "fatou@gmail.com",
        "filiere" => "Design Graphique",
        "niveau" => "Licence 2",
        "classe" => "DG-L1-A"
    ],
    [
        "nom" => "Moussa",
        "prenom" => "Diop",
        "email" => "moussa@gmail.com",
        "filiere" => "Réseaux et Systèmes",
        "niveau" => "Licence 1",
        "classe" => "RS-L1-A"
    ]
];

$filieres = [
    [
        "code" => "GL",
        "libelle" => "Génie Logiciel",
        "responsable" => "M. Diop"
    ],
    [
        "code" => "DG",
        "libelle" => "Design Graphique",
        "responsable" => "Mme Ndiaye"
    ],
    [
        "code" => "RS",
        "libelle" => "Réseaux et Systèmes",
        "responsable" => "M. Fall"
    ],
    [
        "code" => "GE",
        "libelle" => "Gestion des Entreprises",
        "responsable" => "Mme Diallo"
    ],
    [
        "code" => "CD",
        "libelle" => "Communication Digitale",
        "responsable" => "M. Sow"
    ]
];

$niveaux = [
    [
        "code" => "N1",
        "libelle" => "Licence 1"
    ],
    [
        "code" => "N2",
        "libelle" => "Licence 2"
    ],
    [
        "code" => "N3",
        "libelle" => "Licence 3"
    ]
];

$classes = [
    [
        "code" => "GL1",
        "nom" => "GL-L1-A",
        "capacite" => 35,
        "filiere" => "GL",
        "niveau" => "N1"
    ],
    [
        "code" => "GL2",
        "nom" => "GL-L2-A",
        "capacite" => 30,
        "filiere" => "GL",
        "niveau" => "N2"
    ],
    [
        "code" => "GL3",
        "nom" => "GL-L3-A",
        "capacite" => 25,
        "filiere" => "GL",
        "niveau" => "N3"
    ],
    [
        "code" => "DG1",
        "nom" => "DG-L1-A",
        "capacite" => 30,
        "filiere" => "DG",
        "niveau" => "N1"
    ],
    [
        "code" => "RS1",
        "nom" => "RS-L1-A",
        "capacite" => 35,
        "filiere" => "RS",
        "niveau" => "N1"
    ],
    [
        "code" => "RS2",
        "nom" => "RS-L2-A",
        "capacite" => 30,
        "filiere" => "RS",
        "niveau" => "N2"
    ]
];

?>