<?php
namespace App\Controller;

use App\Entity\PageLoadsSecond;
use Doctrine\ORM\EntityManagerInterface;
use Random\RandomException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class LuckyController extends AbstractController
{
    /**
     * @throws RandomException
     */
    #[Route('/lucky/number')]
    public function number(EntityManagerInterface $entityManager): Response
    {
        $number = random_int(0, 100);

        for ($i = 0; $i < 1; $i++) {
            $this->logNumber($entityManager, $number);
        }

        return $this->render('lucky/number.html.twig', [
            'number' => $number,
        ]);
    }

    public function logNumber(EntityManagerInterface $entityManager, int $number): void
    {
        $timestamp = new PageLoadsSecond();
        $timestamp->setTimestamp(time());
        $timestamp->setLuckyNumber($number);

        // tell Doctrine you want to (eventually) save the Product (no queries yet)
        $entityManager->persist($timestamp);

        // actually executes the queries (i.e. the INSERT query)
        $entityManager->flush();
    }
}