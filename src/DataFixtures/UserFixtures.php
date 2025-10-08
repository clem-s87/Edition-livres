<?php

namespace App\DataFixtures;

use App\Entity\Users;
use App\Repository\RoleRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;
    private RoleRepository $roleRepository;

    public function __construct(UserPasswordHasherInterface $hasher, RoleRepository $roleRepository)
    {
        $this->hasher = $hasher;
        $this->roleRepository = $roleRepository;
    }

    public function load(ObjectManager $manager): void
    {
        $adminRole = $this->roleRepository->findOneBy(['name' => 'ROLE_ADMIN']);
        $userRole = $this->roleRepository->findOneBy(['name' => 'ROLE_USER']);
        $ownerRole = $this->roleRepository->findOneBy(['name' => 'ROLE_OWNER']);

        $admin = new Users();
        $admin->setEmail('admin@example.com');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setRole($adminRole);
        $manager->persist($admin);

        $user = new Users();
        $user->setEmail('user@example.com');
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $user->setRole($userRole);
        $manager->persist($user);

        $owner = new Users();
        $owner->setEmail('owner@example.com');
        $owner->setPassword($this->hasher->hashPassword($owner, 'owner123'));
        $owner->setRole($ownerRole);
        $manager->persist($owner);

        $manager->flush();
    }
}
