<?php

namespace App\Controller;

use App\Entity\Proveedor;
use App\Repository\ProveedorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/proveedores')]
class ProveedorController extends AbstractController
{
    #[Route('', name: 'proveedor_index', methods: ['GET'])]
    public function index(ProveedorRepository $repository): JsonResponse
    {
        $proveedores = $repository->findAll();
        return $this->json($proveedores);
    }

    #[Route('/{id}', name: 'proveedor_show', methods: ['GET'])]
    public function show(Proveedor $proveedor): JsonResponse
    {
        return $this->json($proveedor);
    }

    #[Route('', name: 'proveedor_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $proveedor = new Proveedor();
        $proveedor->setNombre($data['nombre']);
        $proveedor->setContacto($data['contacto'] ?? null);
        $proveedor->setDireccion($data['direccion'] ?? null);

        $em->persist($proveedor);
        $em->flush();

        return $this->json($proveedor, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'proveedor_update', methods: ['PUT'])]
    public function update(Request $request, Proveedor $proveedor, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nombre'])) $proveedor->setNombre($data['nombre']);
        if (isset($data['contacto'])) $proveedor->setContacto($data['contacto']);
        if (isset($data['direccion'])) $proveedor->setDireccion($data['direccion']);

        $em->flush();

        return $this->json($proveedor);
    }

    #[Route('/{id}', name: 'proveedor_delete', methods: ['DELETE'])]
    public function delete(Proveedor $proveedor, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($proveedor);
        $em->flush();

        return $this->json(['message' => 'Proveedor eliminado'], Response::HTTP_NO_CONTENT);
    }
}
