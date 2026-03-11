<?php

namespace App\Controller;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/usuarios')]
class UsuarioController extends AbstractController
{
    #[Route('', name: 'usuario_index', methods: ['GET'])]
    public function index(UsuarioRepository $repository): JsonResponse
    {
        $usuarios = $repository->findAll();
        return $this->json($usuarios);
    }

    #[Route('/{id}', name: 'usuario_show', methods: ['GET'])]
    public function show(Usuario $usuario): JsonResponse
    {
        return $this->json($usuario);
    }

    #[Route('', name: 'usuario_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $usuario = new Usuario();
        $usuario->setEmail($data['email']);
        $usuario->setNombre($data['nombre']);
        $usuario->setDireccionEnvio($data['direccion_envio'] ?? null);
        $usuario->setTelefono($data['telefono'] ?? null);
        $usuario->setRoles($data['roles'] ?? ['ROLE_USER']);

        $hashedPassword = $passwordHasher->hashPassword($usuario, $data['password']);
        $usuario->setPassword($hashedPassword);

        $em->persist($usuario);
        $em->flush();

        return $this->json($usuario, Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'usuario_update', methods: ['PUT'])]
    public function update(Request $request, Usuario $usuario, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['email'])) {
            $usuario->setEmail($data['email']);
        }
        if (isset($data['nombre'])) {
            $usuario->setNombre($data['nombre']);
        }
        if (isset($data['direccion_envio'])) {
            $usuario->setDireccionEnvio($data['direccion_envio']);
        }
        if (isset($data['telefono'])) {
            $usuario->setTelefono($data['telefono']);
        }
        if (isset($data['roles'])) {
            $usuario->setRoles($data['roles']);
        }
        
        if (isset($data['password'])) {
            $hashedPassword = $passwordHasher->hashPassword($usuario, $data['password']);
            $usuario->setPassword($hashedPassword);
        }

        $em->flush();

        return $this->json($usuario);
    }

    #[Route('/{id}', name: 'usuario_delete', methods: ['DELETE'])]
    public function delete(Usuario $usuario, EntityManagerInterface $em): JsonResponse
    {
        $em->remove($usuario);
        $em->flush();

        return $this->json(['message' => 'Usuario eliminado'], Response::HTTP_NO_CONTENT);
    }
}
