<?php

namespace App\Controller;

use App\Entity\RecepcionStock;
use App\Repository\RecepcionStockRepository;
use App\Repository\ProveedorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/recepciones-stock')]
class RecepcionStockController extends AbstractController
{
    #[Route('', name: 'recepcion_stock_index', methods: ['GET'])]
    public function index(RecepcionStockRepository $repository): JsonResponse
    {
        $recepciones = $repository->findAll();
        return $this->json($recepciones);
    }

    #[Route('/{id}', name: 'recepcion_stock_show', methods: ['GET'])]
    public function show(RecepcionStock $recepcion): JsonResponse
    {
        return $this->json($recepcion);
    }

    #[Route('', name: 'recepcion_stock_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, ProveedorRepository $proveedorRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $proveedor = $proveedorRepo->find($data['proveedor_id']);
        if (!$proveedor) {
            return $this->json(['error' => 'Proveedor no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $recepcion = new RecepcionStock();
        $recepcion->setProveedor($proveedor);
        $recepcion->setFecha(new \DateTime($data['fecha'] ?? 'now'));
        $recepcion->setTotalRecepcion($data['total_recepcion']);

        $em->persist($recepcion);
        $em->flush();

        return $this->json($recepcion, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'recepcion_stock_update', methods: ['PUT'])]
    public function update(Request $request, RecepcionStock $recepcion, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['fecha'])) $recepcion->setFecha(new \DateTime($data['fecha']));
        if (isset($data['total_recepcion'])) $recepcion->setTotalRecepcion($data['total_recepcion']);

        $em->flush();

        return $this->json($recepcion);
    }

    #[Route('/{id}', name: 'recepcion_stock_delete', methods: ['DELETE'])]
    public function delete(RecepcionStock $recepcion, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($recepcion);
        $em->flush();

        return $this->json(['message' => 'Recepción eliminada'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/proveedor/{id}', name: 'recepcion_stock_by_proveedor', methods: ['GET'])]
    public function byProveedor(int $id, RecepcionStockRepository $repository): JsonResponse
    {
        $recepciones = $repository->findBy(['proveedor' => $id]);
        return $this->json($recepciones);
    }
}
