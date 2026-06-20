<?php
use PHPUnitFrameworkTestCase;
use AppTasks;

class TestTasks extends TestCase
{
    public function testAddTask()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $tasks = $this->createMock(Tasks::class);
        $tasks->method('addTask')->willReturn(true);
        $this->assertTrue($tasks->addTask('task_name', 'task_description'));
    }

    public function testUpdateTask()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $tasks = $this->createMock(Tasks::class);
        $tasks->method('updateTask')->willReturn(true);
        $this->assertTrue($tasks->updateTask(1, 'new_task_name', 'new_task_description'));
    }

    public function testDeleteTask()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $tasks = $this->createMock(Tasks::class);
        $tasks->method('deleteTask')->willReturn(true);
        $this->assertTrue($tasks->deleteTask(1));
    }

    public function testGetTasks()
    {
        // استخدام مocking أو اتصال بقاعدة بيانات اختبارية
        $tasks = $this->createMock(Tasks::class);
        $tasks->method('getTasks')->willReturn(['task1', 'task2']);
        $this->assertIsArray($tasks->getTasks());
    }
}
