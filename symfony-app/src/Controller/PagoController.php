<?php

namespace App\Controller;

use App\Entity\Pago;
use App\Repository\PagoRepository;
use App\Repository\PedidoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/pagos')]
class PagoController extends AbstractController
{
    #[Route('', name: 'pago_index', methods: ['GET'])]
    public function index(PagoRepository $repository): JsonResponse
    {
        $pagos = $repository->findAll();
        return $this->json($pagos);
    }

    #[Route('/{id}', name: 'pago_show', methods: ['GET'])]
    public function show(Pago $pago): JsonResponse
    {
        return $this->json($pago);
    }

    #[Route('', name: 'pago_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, PedidoRepository $pedidoRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $pedido = $pedidoRepo->find($data['pedido_id']);
        if (!$pedido) {
            return $this->json(['error' => 'Pedido no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $pago = new Pago();
        $pago->setPedido($pedido);
        $pago->setFechaPago(new \DateTime($data['fecha_pago'] ?? 'now'));
        $pago->setMonto($data['monto']);
        $pago->setMetodo($data['metodo']);

        $em->persist($pago);
        $em->flush();

        return $this->json($pago, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'pago_update', methods: ['PUT'])]
    public function update(Request $request, Pago $pago, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['fecha_pago'])) $pago->setFechaPago(new \DateTime($data['fecha_pago']));
        if (isset($data['monto'])) $pago->setMonto($data['monto']);
        if (isset($data['metodo'])) $pago->setMetodo($data['metodo']);

        $em->flush();

        return $this->json($pago);
    }

    #[Route('/{id}', name: 'pago_delete', methods: ['DELETE'])]
    public function delete(Pago $pago, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($pago);
        $em->flush();

        return $this->json(['message' => 'Pago eliminado'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/pedido/{id}', name: 'pago_by_pedido', methods: ['GET'])]
    public function byPedido(int $id, PagoRepository $repository): JsonResponse
    {
        $pagos = $repository->findBy(['pedido' => $id]);
        return $this->json($pagos);
    }

    #[Route('/metodo/{metodo}', name: 'pago_by_metodo', methods: ['GET'])]
    public function byMetodo(string $metodo, PagoRepository $repository): JsonResponse
    {
        $pagos = $repository->findBy(['metodo' => $metodo]);
        return $this->json($pagos);
    }
}
