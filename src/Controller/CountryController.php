<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CountryController extends AbstractController
{
    #[Route('/country', name: 'app_country')]
    public function country(): Response
    {
        $countries = ['Togo', 'Taiwan', 'Kyrgyzstan', 'Dominican Republic', 'Algeria', 'Ukraine', 'Croatia'];
        $random = rand(0, 6);
        $country = $countries[$random];
        dd($country);

        return $this->render('country/index.html.twig', [
            'controller_name' => 'CountryController',
        ]);
    }
}
