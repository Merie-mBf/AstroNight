<?php
$apprenants = [
    [
        "id" => 1,
        "nom" => "Ahmed",
        "email" => "ahmed@gmail.com",
        "age" => 24,
        "note" => 15,
        "actif" => true
    ],
    [
        "id" => 2,
        "nom" => "Sara",
        "email" => "sara@gmail.com",
        "age" => 22,
        "note" => 18,
        "actif" => true
    ],
    [
        "id" => 3,
        "nom" => "Youssef",
        "email" => "youssef@gmail.com",
        "age" => 26,
        "note" => 9,
        "actif" => false
    ]
];

/* // Fonctionnalité 1 — Afficher tous les apprenants
function getAllApprenants($apprenants)
{
    return $apprenants;
}
print_r(getAllApprenants($apprenants));


//Fonctionnalité 2 — Rechercher un apprenant
function getApprenantById($apprenants, $id)
{
    foreach ($apprenants as $apprenant) {
        if ($apprenant['id'] == $id) {
            return $apprenant;
        }
    }
}
print_r(getApprenantById($apprenants, 1)); */

//Fonctionnalité 3 — Ajouter un apprenant
function addApprenant(&$apprenants, $nouvelApprenant)
{
    $nouvelApprenant = array_push($apprenants, [
        "id" => 4,
        "nom" => "meriem",
        "email" => "meriem@gmail.com",
        "age" => 21,
        "note" => 20,
        "actif" => true
    ]);
    return $nouvelApprenant;
}
print_r($nouvelApprenant);
