<?php

namespace App\Controller;

use App\Entity\LineaRecepcion;
use App\Repository\LineaRecepcionRepository;
use App\Repository\RecepcionStockRepository;
use App\Repository\TelaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/lineas-recepcion')]
class LineaRecepcionController extends AbstractController
{
    #[Route('', name: 'linea_recepcion_index', methods: ['GET'])]
    public function index(LineaRecepcionRepository $repository): JsonResponse
    {
        $lineas = $repository->findAll();
        return $this->json($lineas);
    }

    #[Route('/{id}', name: 'linea_recepcion_show', methods: ['GET'])]
    public function show(LineaRecepcion $linea): JsonResponse
    {
        return $this->json($linea);
    }

    #[Route('', name: 'linea_recepcion_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, RecepcionStockRepository $recepcionRepo, TelaRepository $telaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $recepcion = $recepcionRepo->find($data['recepcion_id']);
        if (!$recepcion) {
            return $this->json(['error' => 'Recepción no encontrada'], Response::HTTP_NOT_FOUND);
        }

        $tela = $telaRepo->find($data['tela_id']);
        if (!$tela) {
            return $this->json(['error' => 'Tela no encontrada'], Response::HTTP_NOT_FOUND);
        }

        $linea = new LineaRecepcion();
        $linea->setRecepcion($recepcion);
        $linea->setTela($tela);
        $linea->setCantidadMetros($data['cantidad_metros']);
        $linea->setPrecioCompra($data['precio_compra']);

        // Aumentar stock
        $cantidad = (float)$data['cantidad_metros'];
        $tela->aumentarStock($cantidad);

        $em->persist($linea);
        $em->flush();

        return $this->json($linea, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'linea_recepcion_update', methods: ['PUT'])]
    public function update(Request $request, LineaRecepcion $linea, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['cantidad_metros'])) $linea->setCantidadMetros($data['cantidad_metros']);
        if (isset($data['precio_compra'])) $linea->setPrecioCompra($data['precio_compra']);

        $em->flush();

        return $this->json($linea);
    }

    #[Route('/{id}', name: 'linea_recepcion_delete', methods: ['DELETE'])]
    public function delete(LineaRecepcion $linea, EntityManagerInterface $em): JsonResponse
    {
        // Reducir stock
        $tela = $linea->getTela();
        $cantidad = (float)$linea->getCantidadMetros();
        $tela->reducirStock($cantidad);

        $em->remove($linea);
        $em->flush();

        return $this->json(['message' => 'Línea eliminada'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/recepcion/{id}', name: 'linea_recepcion_by_recepcion', methods: ['GET'])]
    public function byRecepcion(int $id, LineaRecepcionRepository $repository): JsonResponse
    {
        $lineas = $repository->findBy(['recepcion' => $id]);
        return $this->json($lineas);
    }
}
