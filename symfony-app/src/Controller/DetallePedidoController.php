<?php

namespace App\Controller;

use App\Entity\DetallePedido;
use App\Repository\DetallePedidoRepository;
use App\Repository\PedidoRepository;
use App\Repository\TelaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/detalles-pedido')]
class DetallePedidoController extends AbstractController
{
    #[Route('', name: 'detalle_pedido_index', methods: ['GET'])]
    public function index(DetallePedidoRepository $repository): JsonResponse
    {
        $detalles = $repository->findAll();
        return $this->json($detalles);
    }

    #[Route('/{id}', name: 'detalle_pedido_show', methods: ['GET'])]
    public function show(DetallePedido $detalle): JsonResponse
    {
        return $this->json($detalle);
    }

    #[Route('', name: 'detalle_pedido_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, PedidoRepository $pedidoRepo, TelaRepository $telaRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $pedido = $pedidoRepo->find($data['pedido_id']);
        if (!$pedido) {
            return $this->json(['error' => 'Pedido no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $tela = $telaRepo->find($data['tela_id']);
        if (!$tela) {
            return $this->json(['error' => 'Tela no encontrada'], Response::HTTP_NOT_FOUND);
        }

        // Verificar stock
        $cantidad = (float)$data['cantidad_metros'];
        if (!$tela->tieneStockSuficiente($cantidad)) {
            return $this->json(['error' => 'Stock insuficiente'], Response::HTTP_BAD_REQUEST);
        }

        $detalle = new DetallePedido();
        $detalle->setPedido($pedido);
        $detalle->setTela($tela);
        $detalle->setCantidadMetros($data['cantidad_metros']);
        $detalle->setPrecioUnitarioVenta($data['precio_unitario_venta']);

        // Reducir stock
        $tela->reducirStock($cantidad);

        $em->persist($detalle);
        $em->flush();

        return $this->json($detalle, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'detalle_pedido_update', methods: ['PUT'])]
    public function update(Request $request, DetallePedido $detalle, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['cantidad_metros'])) $detalle->setCantidadMetros($data['cantidad_metros']);
        if (isset($data['precio_unitario_venta'])) $detalle->setPrecioUnitarioVenta($data['precio_unitario_venta']);

        $em->flush();

        return $this->json($detalle);
    }

    #[Route('/{id}', name: 'detalle_pedido_delete', methods: ['DELETE'])]
    public function delete(DetallePedido $detalle, EntityManagerInterface $em): JsonResponse
    {
        // Devolver stock
        $tela = $detalle->getTela();
        $cantidad = (float)$detalle->getCantidadMetros();
        $tela->aumentarStock($cantidad);

        $em->remove($detalle);
        $em->flush();

        return $this->json(['message' => 'Detalle eliminado'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/pedido/{id}', name: 'detalle_pedido_by_pedido', methods: ['GET'])]
    public function byPedido(int $id, DetallePedidoRepository $repository): JsonResponse
    {
        $detalles = $repository->findBy(['pedido' => $id]);
        return $this->json($detalles);
    }
}
