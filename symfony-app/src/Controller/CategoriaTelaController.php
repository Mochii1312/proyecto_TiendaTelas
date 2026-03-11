<?php

namespace App\Controller;

use App\Entity\CategoriaTela;
use App\Repository\CategoriaTelaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/categorias-tela')]
class CategoriaTelaController extends AbstractController
{
    #[Route('', name: 'categoria_tela_index', methods: ['GET'])]
    public function index(CategoriaTelaRepository $repository): JsonResponse
    {
        $categorias = $repository->findAll();
        return $this->json($categorias);
    }

    #[Route('/{id}', name: 'categoria_tela_show', methods: ['GET'])]
    public function show(CategoriaTela $categoria): JsonResponse
    {
        return $this->json($categoria);
    }

    #[Route('', name: 'categoria_tela_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $categoria = new CategoriaTela();
        $categoria->setNombre($data['nombre']);

        $em->persist($categoria);
        $em->flush();

        return $this->json($categoria, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'categoria_tela_update', methods: ['PUT'])]
    public function update(Request $request, CategoriaTela $categoria, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nombre'])) $categoria->setNombre($data['nombre']);

        $em->flush();

        return $this->json($categoria);
    }

    #[Route('/{id}', name: 'categoria_tela_delete', methods: ['DELETE'])]
    public function delete(CategoriaTela $categoria, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($categoria);
        $em->flush();

        return $this->json(['message' => 'Categoría eliminada'], Response::HTTP_NO_CONTENT);
    }
}
