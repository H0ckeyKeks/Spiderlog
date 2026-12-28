<?php declare(strict_types=1);

namespace App\Controller;

use App\Entity\Feedings;
use App\Form\FeedingType;
use App\Repository\SpiderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class FeedingController extends AbstractController
{
    #[Route('/fuetterung/neu', name: 'app_feeding_new', methods: ['GET', 'POST'])]
    public function new(Request $request, SpiderRepository $spiderRepository, EntityManagerInterface $entityManager): Response
    {
        $spider = null;
        $spiderName = $request->query->get('spinne');

        if ($spiderName !== null) {
            $spider = $spiderRepository->findOneBy(['name' => $spiderName]);

            if ($spider === null) {
                throw new NotFoundHttpException('Spinne nicht gefunden');
            }
        }

        $feeding = new Feedings();
        $feeding->setDate(new \DateTimeImmutable());

        if ($spider !== null) {
            $feeding->setSpider($spider);
        }

        $form = $this->createForm(FeedingType::class, $feeding, ['with_spider' => $spider === null]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($feeding);
            $entityManager->flush();

            $this->addFlash('success', 'Fütterung gespeichert');

            return $this->redirectToRoute('app_spider_show', ['name' => $feeding->getSpider()->getName()]);
        }

        return $this->render('feeding/new.html.twig', [
            'form' => $form,
        ]);
    }
}
