<?php

namespace App\Controller;

use App\Entity\Pedido;
use App\Repository\PedidoRepository;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/pedidos')]
class PedidoController extends AbstractController
{
    #[Route('', name: 'pedido_index', methods: ['GET'])]
    public function index(PedidoRepository $repository): JsonResponse
    {
        $pedidos = $repository->findAll();
        return $this->json($pedidos);
    }

    #[Route('/{id}', name: 'pedido_show', methods: ['GET'])]
    public function show(Pedido $pedido): JsonResponse
    {
        return $this->json($pedido);
    }

    #[Route('', name: 'pedido_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, UsuarioRepository $usuarioRepo): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $usuario = $usuarioRepo->find($data['usuario_id']);
        if (!$usuario) {
            return $this->json(['error' => 'Usuario no encontrado'], Response::HTTP_NOT_FOUND);
        }

        $pedido = new Pedido();
        $pedido->setUsuario($usuario);
        $pedido->setFecha(new \DateTime($data['fecha'] ?? 'now'));
        $pedido->setTotal($data['total']);
        $pedido->setEstado($data['estado'] ?? 'pendiente');

        $em->persist($pedido);
        $em->flush();

        return $this->json($pedido, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'pedido_update', methods: ['PUT'])]
    public function update(Request $request, Pedido $pedido, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['fecha'])) $pedido->setFecha(new \DateTime($data['fecha']));
        if (isset($data['total'])) $pedido->setTotal($data['total']);
        if (isset($data['estado'])) $pedido->setEstado($data['estado']);

        $em->flush();

        return $this->json($pedido);
    }

    #[Route('/{id}', name: 'pedido_delete', methods: ['DELETE'])]
    public function delete(Pedido $pedido, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($pedido);
        $em->flush();

        return $this->json(['message' => 'Pedido eliminado'], Response::HTTP_NO_CONTENT);
    }

    #[Route('/usuario/{id}', name: 'pedido_by_usuario', methods: ['GET'])]
    public function byUsuario(int $id, PedidoRepository $repository): JsonResponse
    {
        $pedidos = $repository->findBy(['usuario' => $id]);
        return $this->json($pedidos);
    }
}
