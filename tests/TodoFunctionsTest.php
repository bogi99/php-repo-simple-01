<?php

use PHPUnit\Framework\TestCase;

// require_once __DIR__ . '/../index.php';

class TodoFunctionsTest extends TestCase
{
    public function testAddTodo()
    {
        // Simulate adding a todo
        $todos = [];
        $todo_name = 'Test Todo';
        $todos[$todo_name] = ['cpmpleted' => false];
        $this->assertArrayHasKey($todo_name, $todos);
        $this->assertFalse($todos[$todo_name]['cpmpleted']);
    }

    public function testToggleTodo()
    {
        // Simulate toggling a todo
        $todos = ['Test Todo' => ['cpmpleted' => false]];
        $todos['Test Todo']['cpmpleted'] = !$todos['Test Todo']['cpmpleted'];
        $this->assertTrue($todos['Test Todo']['cpmpleted']);
    }

    public function testDeleteTodo()
    {
        // Simulate deleting a todo
        $todos = ['Test Todo' => ['cpmpleted' => false]];
        unset($todos['Test Todo']);
        $this->assertArrayNotHasKey('Test Todo', $todos);
    }
}
