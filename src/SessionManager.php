<?php

namespace App;

class SessionManager
{
    /**
     * @var array Эмуляция хранилища сессии
     */
    private $sessionData = [];

    /**
     * @var bool Флаг, эмулирующий статус сессии
     */
    private $isStarted = false;

    /**
     * Эмулирует начало сессии.
     * @return bool
     */
    public function start(): bool
    {
        if ($this->isStarted) {
            return false;
        }

        $this->isStarted = true;
        $this->sessionData = [];
        return true;
    }

    /**
     * Устанавливает значение в сессию.
     * @param string $key
     * @param mixed $value
     * @throws \RuntimeException Если сессия не запущена
     */
    public function set(string $key, $value): void
    {
        if (!$this->isStarted) {
            throw new \RuntimeException('Сессия не активна. Сначала вызовите start().');
        }

        $this->sessionData[$key] = $value;
    }

    /**
     * Получает значение из сессии.
     * @param string $key
     * @param mixed $default Значение по умолчанию, если ключ не найден
     * @return mixed
     * @throws \RuntimeException Если сессия не запущена
     */
    public function get(string $key, $default = null)
    {
        if (!$this->isStarted) {
            throw new \RuntimeException('Сессия не активна. Сначала вызовите start().');
        }

        return $this->sessionData[$key] ?? $default;
    }

    /**
     * Эмулирует уничтожение сессии (очистка всех данных).
     * @return bool
     */
    public function destroy(): bool
    {
        if (!$this->isStarted) {
            return false;
        }

        $this->sessionData = [];
        $this->isStarted = false;
        return true;
    }

    /**
     * Вспомогательный метод для отладки (не для тестирования).
     * @return array
     */
    public function getSessionData(): array
    {
        return $this->sessionData;
    }

    /**
     * Вспомогательный метод для отладки (не для тестирования).
     * @return bool
     */
    public function isSessionStarted(): bool
    {
        return $this->isStarted;
    }
}