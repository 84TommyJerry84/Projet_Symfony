<?php
// src/Service/MenuService.php
namespace App\Service;

class MenuService
{
    public function getMenuItems(): array
    {
        return [
            ['label' => 'Accueil', 'route' => 'menu'],
            ['label' => 'Article', 'route' => 'app_article_index'],
            ['label' => 'Commentaire', 'route' => 'app_commentaire_index'],
            ['label' => 'Categorie', 'route' => 'app_categorie_index'],
        ];
    }
}
