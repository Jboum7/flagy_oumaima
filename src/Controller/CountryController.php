<?php

namespace App\Controller;

use App\Entity\Country;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class CountryController extends AbstractController
{
    public function __construct(
        private HttpClientInterface $client,
    )
    {
    }

    #[Route('/country', name: 'app_country')]
    public function country(EntityManagerInterface $entityManager): Response
    {
        $countries = ['Algeria', 'Palestine', 'Croatia', 'Belgium', 'South Korea', 'Senegal', 'Singapore', 'Finland', 'Egypt', 'Palau'];
        $random = rand(0, 6);
        $randomcountry = $countries[$random];
        #dd($country);

        $ifCountryExist = $entityManager->getRepository(Country::class)->findOneBy(['name' => $randomcountry]);
        if (!$ifCountryExist ) {
            $response = $this->client->request(
                'GET',
                'https://restcountries.com/v3.1/name/' .$randomcountry
            );

            $content = $response->toArray();
            dump($content);
            dump($capital = $content[0]["capital"][0]);
            dump($flag = $content[0]["flags"]["png"]);
            dump($population = $content[0]["population"]);
            //dump et console log non pas de type

            $country = new Country();
            $country->setName($randomcountry);
            $country->setCapital($capital);
            $country->setFlag($flag);
            $country->setPopulation($population);
            $country->setDate(new \DateTime());


            $entityManager->persist($country);
            $entityManager->flush();
            $ifCountryExist = $country;

        }

        return $this->render('country/index.html.twig', [
            'country' => $ifCountryExist,
        ]);
        }
    }

