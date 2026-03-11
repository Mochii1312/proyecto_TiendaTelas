<?php

namespace App\Controller;

use App\Entity\Tela;
use App\Repository\TelaRepository;
use App\Repository\CategoriaTelaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/telas')]
class TelaController extends AbstractController
{
    #[Route('', name: 'tela_index', methods: ['GET'])]
    public function index(TelaRepository $repository): JsonResponse
    {
        $telas = $repository->findAll();
        return $this->json($telas);
    }

    #[Route('/{id}', name: 'tela_show', methods: ['GET'])]
    public function show(Tela $tela): JsonResponse
    {
        return $this->json($tela);
    }

    #[Route('', name: 'tela_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, CategoriaTelaRepository $categoriaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $categoria = $categoriaRepo->find($data['categoria_id']);
        if (!$categoria) {
            return $this->json(['error' => 'Categoría no encontrada'], Response::HTTP_NOT_FOUND);
        }

        $tela = new Tela();
        $tela->setCategoria($categoria);
        $tela->setNombre($data['nombre']);
        $tela->setDescripcion($data['descripcion'] ?? null);
        $tela->setAncho($data['ancho']);
        $tela->setPrecioMetro($data['precio_metro']);
        $tela->setStockActualMetros($data['stock_actual_metros'] ?? '0');

        $em->persist($tela);
        $em->flush();

        return $this->json($tela, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'tela_update', methods: ['PUT'])]
    public function update(Request $request, Tela $tela, EntityManagerInterface $em, CategoriaTelaRepository $categoriaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['categoria_id'])) {
            $categoria = $categoriaRepo->find($data['categoria_id']);
            if ($categoria) $tela->setCategoria($categoria);
        }
        if (isset($data['nombre'])) $tela->setNombre($data['nombre']);
        if (isset($data['descripcion'])) $tela->setDescripcion($data['descripcion']);
        if (isset($data['ancho'])) $tela->setAncho($data['ancho']);
        if (isset($data['precio_metro'])) $tela->setPrecioMetro($data['precio_metro']);
        if (isset($data['stock_actual_metros'])) $tela->setStockActualMetros($data['stock_actual_metros']);

        $em->flush();

        return $this->json($tela);
    }

    #[Route('/{id}', name: 'tela_delete', methods: ['DELETE'])]
    public function delete(Tela $tela, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($tela);
        $em->flush();

        return $this->json(['message' => 'Tela eliminada'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/categoria/{id}', name: 'tela_by_categoria', methods: ['GET'])]
    public function byCategoria(int $id, TelaRepository $repository): JsonResponse
    {
        $telas = $repository->findBy(['categoria' => $id]);
        return $this->json($telas);
    }

    #[Route('/stock-bajo/{minimo}', name: 'tela_stock_bajo', methods: ['GET'])]
    public function stockBajo(float $minimo, TelaRepository $repository): JsonResponse
    {
        $qb = $repository->createQueryBuilder('t');
        $telas = $qb
            ->where('t.stockActualMetros < :minimo')
            ->setParameter('minimo', $minimo)
            ->orderBy('t.stockActualMetros', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->json($telas);
    }
}
