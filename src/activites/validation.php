<?php
function validerActivite(array $data): array
{
    $arrErrors = [];
    if (trim($data['nom']) === '') {
        $arrErrors[] = "Le nom de l'activité est obligatoire";
    }

    if (strlen($data['nom']) > 100) {
        $arrErrors[] = "Le nom ne doit pas dépasser 100 caractères";
    }

    if(trim($data['description']) === ''){
        $arrErrors[] = "La description de l'activité est obligatoire";
    }
    
    if (strlen($data['description']) > 500) {
        $arrErrors[] = "La description ne doit pas dépasser 500 caractères.";
    }

    return  $arrErrors;
}
