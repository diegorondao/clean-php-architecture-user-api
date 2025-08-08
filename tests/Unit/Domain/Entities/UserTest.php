<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Entities;

use App\Domain\Entities\User;
use App\Domain\ValueObjects\Email;
use App\Domain\ValueObjects\Password;
use App\Domain\Exceptions\InvalidUserDataException;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function testCreateUserWithValidData(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        
        $user = new User('João Silva', $email, $password);
        
        $this->assertNull($user->getId());
        $this->assertEquals('João Silva', $user->getName());
        $this->assertEquals($email, $user->getEmail());
        $this->assertEquals($password, $user->getPassword());
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $user->getUpdatedAt());
    }

    public function testCreateUserWithId(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $createdAt = new \DateTimeImmutable('2023-01-01 10:00:00');
        $updatedAt = new \DateTimeImmutable('2023-01-01 11:00:00');
        
        $user = new User('João Silva', $email, $password, 1, $createdAt, $updatedAt);
        
        $this->assertEquals(1, $user->getId());
        $this->assertEquals($createdAt, $user->getCreatedAt());
        $this->assertEquals($updatedAt, $user->getUpdatedAt());
    }

    public function testCreateUserWithInvalidName(): void
    {
        $this->expectException(InvalidUserDataException::class);
        $this->expectExceptionMessage('Nome não pode estar vazio');
        
        $email = new Email('test@example.com');
        $password = new Password('password123');
        
        new User('', $email, $password);
    }

    public function testCreateUserWithNameTooShort(): void
    {
        $this->expectException(InvalidUserDataException::class);
        $this->expectExceptionMessage('Nome deve ter pelo menos 2 caracteres');
        
        $email = new Email('test@example.com');
        $password = new Password('password123');
        
        new User('A', $email, $password);
    }

    public function testCreateUserWithNameTooLong(): void
    {
        $this->expectException(InvalidUserDataException::class);
        $this->expectExceptionMessage('Nome não pode ter mais de 100 caracteres');
        
        $email = new Email('test@example.com');
        $password = new Password('password123');
        
        $longName = str_repeat('A', 101);
        new User($longName, $email, $password);
    }

    public function testUpdateUser(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password);
        
        $newEmail = new Email('joao@example.com');
        $user->update('João Silva Atualizado', $newEmail);
        
        $this->assertEquals('João Silva Atualizado', $user->getName());
        $this->assertEquals($newEmail, $user->getEmail());
    }

    public function testUpdateUserWithInvalidName(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password);
        
        $this->expectException(InvalidUserDataException::class);
        $this->expectExceptionMessage('Nome não pode estar vazio');
        
        $newEmail = new Email('joao@example.com');
        $user->update('', $newEmail);
    }

    public function testUpdatePassword(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password);
        
        $newPassword = new Password('newpassword123');
        $user->updatePassword($newPassword);
        
        $this->assertEquals($newPassword, $user->getPassword());
    }

    public function testVerifyPassword(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password);
        
        $this->assertTrue($user->verifyPassword('password123'));
        $this->assertFalse($user->verifyPassword('wrongpassword'));
    }

    public function testToArray(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password, 1);
        
        $array = $user->toArray();
        
        $this->assertEquals(1, $array['id']);
        $this->assertEquals('João Silva', $array['name']);
        $this->assertEquals('test@example.com', $array['email']);
        $this->assertArrayHasKey('created_at', $array);
        $this->assertArrayHasKey('updated_at', $array);
    }

    public function testToPublicArray(): void
    {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $user = new User('João Silva', $email, $password, 1);
        
        $array = $user->toPublicArray();
        
        $this->assertEquals(1, $array['id']);
        $this->assertEquals('João Silva', $array['name']);
        $this->assertEquals('test@example.com', $array['email']);
        $this->assertArrayHasKey('created_at', $array);
        $this->assertArrayHasKey('updated_at', $array);
        $this->assertArrayNotHasKey('password', $array);
    }
} 