<?php

namespace Tests;

use App\SessionManager;
use PHPUnit\Framework\TestCase;

class SessionManagerTest extends TestCase
{
    /**
     * @var SessionManager Экземпляр тестируемого класса
     */
    private $sessionManager;

    /**
     * Этот метод вызывается перед КАЖДЫМ тестом.
     */
    protected function setUp(): void
    {
        $this->sessionManager = new SessionManager();
    }

    public function testStartSessionSuccessfully(): void
    {
        $result = $this->sessionManager->start();

        $this->assertTrue($result);
        $this->assertTrue($this->sessionManager->isSessionStarted());
    }

    public function testStartAlreadyActiveSessionReturnsFalse(): void
    {
        $this->sessionManager->start(); // Первый вызов
        $result = $this->sessionManager->start(); // Второй вызов

        $this->assertFalse($result);
    }

    public function testSetAndGetValue(): void
    {
        $this->sessionManager->start();

        $this->sessionManager->set('user_id', 123);
        $this->sessionManager->set('user_name', 'Alice');

        $this->assertEquals(123, $this->sessionManager->get('user_id'));
        $this->assertEquals('Alice', $this->sessionManager->get('user_name'));
    }

    public function testGetReturnsDefaultForNonExistentKey(): void
    {
        $this->sessionManager->start();

        $value = $this->sessionManager->get('non_existent_key', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    public function testSetThrowsExceptionIfSessionNotStarted(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Сессия не активна.');

        // Пытаемся установить значение без вызова start()
        $this->sessionManager->set('key', 'value');
    }

    public function testGetThrowsExceptionIfSessionNotStarted(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Сессия не активна.');

        // Пытаемся получить значение без вызова start()
        $this->sessionManager->get('key');
    }

    public function testDestroyActiveSession(): void
    {
        $this->sessionManager->start();
        $this->sessionManager->set('data', 'important');

        $result = $this->sessionManager->destroy();

        $this->assertTrue($result);
        $this->assertFalse($this->sessionManager->isSessionStarted());
        $this->assertEmpty($this->sessionManager->getSessionData());
    }

    public function testDestroyInactiveSessionReturnsFalse(): void
    {
        // Не вызываем start()
        $result = $this->sessionManager->destroy();

        $this->assertFalse($result);
    }

    public function testFullSessionLifecycle(): void
    {
        // 1. Старт
        $this->assertTrue($this->sessionManager->start());

        // 2. Запись данных
        $this->sessionManager->set('cart_items', ['item1', 'item2']);
        $this->assertEquals(['item1', 'item2'], $this->sessionManager->get('cart_items'));

        // 3. Уничтожение
        $this->assertTrue($this->sessionManager->destroy());

        // 4. Проверка, что после destroy данные недоступны и сессия неактивна
        $this->assertFalse($this->sessionManager->isSessionStarted());
        // Повторная попытка set или get должна вызвать исключение
        $this->expectException(\RuntimeException::class);
        $this->sessionManager->get('cart_items');
    }
}