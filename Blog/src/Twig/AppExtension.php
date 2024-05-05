<?php
// src/Twig/MenuExtension.php
namespace App\Twig;

use App\Service\MenuService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('menuItems', [$this, 'getMenuItems']),
        ];
    }

    public function getMenuItems()
    {
        return $this->menuService->getMenuItems();
    }
}
